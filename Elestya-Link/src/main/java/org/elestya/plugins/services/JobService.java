package org.elestya.plugins.services;

import fr.elestya.core.ElestyaCore;
import fr.elestya.core.job.JobManager;
import org.bukkit.configuration.file.YamlConfiguration;
import org.elestya.plugins.ElestyaLink;
import org.elestya.plugins.database.Database;

import java.io.File;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.Statement;
import java.util.*;

public class JobService {

    public enum Job {
        MINEUR, BUCHERON, PECHEUR, FERMIER, CONSTRUCTEUR, EXPLORATEUR
    }

    public record JobData(int level, int prestige) {
        /** Retourne les valeurs par défaut d'un métier qui n'a pas encore été enregistré. */
        public static JobData defaults() {
            return new JobData(1, 0);
        }
    }

    private final Database database;
    private final ElestyaCore core;
    private final JobManager jobManager;
    private final ElestyaLink plugin;
    private File cachedCoreConfigFile;
    private YamlConfiguration cachedCoreConfig;
    private long cachedCoreConfigLastModified = -1;
    private long cachedCoreConfigLength = -1;
    private File missingCoreConfigFile;

    /** Initialise le service des métiers et crée sa table SQL. */
    public JobService(Database database, ElestyaCore core, ElestyaLink plugin) {
        this.database = database;
        this.core = core;
        this.jobManager = core.getJobs();
        this.plugin = plugin;

        createJobTable();
    }

    /** Crée la table qui conserve le niveau et le prestige de chaque métier. */
    private void createJobTable() {
        String sql = """
            CREATE TABLE IF NOT EXISTS players_jobs (
                uuid VARCHAR(36) NOT NULL,
                metier VARCHAR(32) NOT NULL,
                level INT NOT NULL DEFAULT 1,
                prestige INT NOT NULL DEFAULT 0,
                PRIMARY KEY (uuid, metier)
            )""";

        try (Connection c = database.connection(); Statement st = c.createStatement()) {
            st.executeUpdate(sql);
        } catch (Exception e) {
            throw new RuntimeException(e);
        }
    }

    /** Charge toutes les données de métier du joueur en complétant les valeurs absentes par défaut. */
    public Map<Job, JobData> loadJobs(UUID uuid) {
        Objects.requireNonNull(uuid);

        Map<Job, JobData> jobs = new EnumMap<>(Job.class);
        for (Job job : Job.values()) {
            jobs.put(job, JobData.defaults());
        }

        String sql = "SELECT metier, level, prestige FROM players_jobs WHERE uuid = ?";

        try (Connection c = database.connection(); PreparedStatement st = c.prepareStatement(sql)) {
            st.setString(1, uuid.toString());

            try (ResultSet rs = st.executeQuery()) {
                while (rs.next()) {
                    try {
                        Job job = Job.valueOf(rs.getString("metier"));
                        jobs.put(job, new JobData(rs.getInt("level"), rs.getInt("prestige")));
                    } catch (IllegalArgumentException ignored) {
                    }
                }
            }
        } catch (Exception e) {
            throw new RuntimeException(e);
        }

        return jobs;
    }

    /** Charge les données d'un métier précis ou retourne ses valeurs par défaut. */
    public JobData loadJob(UUID uuid, Job job) {
        Objects.requireNonNull(uuid);
        Objects.requireNonNull(job);

        String sql = "SELECT level, prestige FROM players_jobs WHERE uuid = ? AND metier = ?";

        try (Connection c = database.connection(); PreparedStatement st = c.prepareStatement(sql)) {
            st.setString(1, uuid.toString());
            st.setString(2, job.name());

            try (ResultSet rs = st.executeQuery()) {
                if (rs.next()) {
                    return new JobData(rs.getInt("level"), rs.getInt("prestige"));
                }
            }
        } catch (Exception e) {
            throw new RuntimeException(e);
        }

        return JobData.defaults();
    }

    /** Enregistre en base le niveau et le prestige d'un métier du système central. */
    public void saveJob(UUID uuid, fr.elestya.core.job.Job job) {
        Objects.requireNonNull(uuid);
        Objects.requireNonNull(job);

        String sql = """
            INSERT INTO players_jobs (uuid, metier, level, prestige) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE level = VALUES(level), prestige = VALUES(prestige)""";

        try (Connection c = database.connection(); PreparedStatement st = c.prepareStatement(sql)) {
            st.setString(1, uuid.toString());
            st.setString(2, job.name());
            st.setInt(3, jobManager.niveau(uuid, job));

            int prestige = loadCoreConfig(core, "arbres-metiers.yml").getInt("joueurs." + uuid + "." + job.cle()+".points");

            st.setInt(4, prestige);
            st.executeUpdate();
        } catch (Exception e) {
            throw new RuntimeException(e);
        }
    }

    /** Récupère puis enregistre en base tous les métiers d'un joueur. */
    public void savePlayerJobs(UUID uuid) {
        Objects.requireNonNull(uuid);

        String fileName = plugin.getConfig().getString("jobs.prestige-file", "arbres-metiers.yml");
        YamlConfiguration config = loadCoreConfig(core, fileName);
        Map<fr.elestya.core.job.Job, JobData> jobs = new HashMap<>();
        for (fr.elestya.core.job.Job job : fr.elestya.core.job.Job.values()) {
            int level = jobManager.niveau(uuid, job);
            int prestige = config.getInt("joueurs." + uuid + "." + job.cle() + ".points");
            jobs.put(job, new JobData(level, prestige));
        }
        saveJobs(uuid, jobs);
    }

    /** Enregistre en une transaction SQL les données de métiers fournies pour un joueur. */
    public void saveJobs(UUID uuid, Map<fr.elestya.core.job.Job, JobData> jobs) {
        Objects.requireNonNull(uuid);
        Objects.requireNonNull(jobs);

        if (jobs.isEmpty()) return;

        String sql = """
            INSERT INTO players_jobs (uuid, metier, level, prestige) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE level = VALUES(level), prestige = VALUES(prestige)""";

        try (Connection c = database.connection()) {
            c.setAutoCommit(false);

            try (PreparedStatement st = c.prepareStatement(sql)) {
                for (Map.Entry<fr.elestya.core.job.Job, JobData> entry : jobs.entrySet()) {
                    st.setString(1, uuid.toString());
                    st.setString(2, entry.getKey().name());
                    st.setInt(3, entry.getValue().level());
                    st.setInt(4, entry.getValue().prestige());
                    st.addBatch();
                }

                st.executeBatch();
                c.commit();
            } catch (Exception e) {
                c.rollback();
                throw e;
            }
        } catch (Exception e) {
            throw new RuntimeException(e);
        }
    }

    /** Charge la configuration YAML du cœur et réutilise sa version en cache si elle est inchangée. */
    public synchronized YamlConfiguration loadCoreConfig(ElestyaCore core, String fileName) {
        File file = new File(core.getDataFolder(), fileName);

        if (!file.exists()) {
            if (!file.equals(missingCoreConfigFile)) {
                plugin.getLogger().warning("Fichier introuvable : " + file.getAbsolutePath());
            }
            missingCoreConfigFile = file;
            return new YamlConfiguration();
        }

        long lastModified = file.lastModified();
        long length = file.length();
        if (file.equals(cachedCoreConfigFile)
                && cachedCoreConfig != null
                && lastModified == cachedCoreConfigLastModified
                && length == cachedCoreConfigLength) {
            missingCoreConfigFile = null;
            return cachedCoreConfig;
        }

        cachedCoreConfigFile = file;
        cachedCoreConfig = YamlConfiguration.loadConfiguration(file);
        cachedCoreConfigLastModified = lastModified;
        cachedCoreConfigLength = length;
        missingCoreConfigFile = null;
        return cachedCoreConfig;
    }
}