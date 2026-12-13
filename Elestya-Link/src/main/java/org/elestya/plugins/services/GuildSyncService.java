package org.elestya.plugins.services;

import fr.elestya.core.ElestyaCore;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.database.Database;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.sql.Statement;
import java.util.Map;
import java.util.Objects;
import java.util.Optional;
import java.util.UUID;
import java.util.logging.Level;

public class GuildSyncService {

    private final Database database;
    private final Plugin plugin;
    private final long sqlErrorLogIntervalMs;
    @SuppressWarnings({"unused", "FieldCanBeLocal"})
    private final ElestyaCore core;
    private long lastReplaceAllErrorLogAt;
    private int suppressedReplaceAllErrors;
    private String lastReplaceAllErrorMessage;

    /** Initialise le service de synchronisation et crée la table des membres de guildes. */
    public GuildSyncService(Database database, Plugin plugin, ElestyaCore core) {
        this.database = Objects.requireNonNull(database);
        this.plugin = Objects.requireNonNull(plugin);
        long errorLogIntervalSeconds = Math.max(0, plugin.getConfig().getLong(
                "guild-sync.sql-error-log-interval-seconds", 60));
        this.sqlErrorLogIntervalMs = Math.min(errorLogIntervalSeconds, Long.MAX_VALUE / 1000L) * 1000L;
        this.core = core;

        createTable();
    }

    /** Crée la table SQL qui associe chaque joueur à sa guilde. */
    public void createTable() {
        try (Connection c = database.connection(); Statement st = c.createStatement()) {
            st.executeUpdate("CREATE TABLE IF NOT EXISTS guild_members ("
                    + "player_uuid CHAR(36) NOT NULL PRIMARY KEY, "
                    + "guild_name VARCHAR(64) NOT NULL, "
                    + "INDEX idx_guild_name (guild_name)"
                    + ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (GuildSyncService.createTable) : " + e.getMessage());
        }
    }

    /** Remplace transactionnellement les associations SQL par les membres fournis. */
    public void replaceAll(Map<UUID, String> memberToGuild) {
        if (memberToGuild == null || memberToGuild.isEmpty()) {
            plugin.getLogger().warning("GuildSyncService.replaceAll ignoré : map vide.");
            return;
        }
        doReplaceAll(memberToGuild);
    }

    /** Vide la table pour représenter l'absence de toute guilde. */
    public void clearAll() {
        doReplaceAll(Map.of());
    }

    /** Remplace toutes les associations en base au moyen d'une transaction SQL. */
    private void doReplaceAll(Map<UUID, String> memberToGuild) {
        try (Connection c = database.connection()) {
            boolean previousAutoCommit = c.getAutoCommit();
            c.setAutoCommit(false);
            try (Statement st = c.createStatement();
                 PreparedStatement ps = c.prepareStatement(
                         "INSERT INTO guild_members (player_uuid, guild_name) VALUES (?, ?)")) {
                st.executeUpdate("DELETE FROM guild_members");
                for (Map.Entry<UUID, String> e : memberToGuild.entrySet()) {
                    ps.setString(1, e.getKey().toString());
                    ps.setString(2, e.getValue());
                    ps.addBatch();
                }
                ps.executeBatch();
                c.commit();
                logReplaceAllRecovery();
            } catch (SQLException e) {
                try {
                    c.rollback();
                } catch (SQLException rollbackError) {
                    e.addSuppressed(rollbackError);
                }
                throw e;
            } finally {
                try {
                    c.setAutoCommit(previousAutoCommit);
                } catch (SQLException ignored) { }
            }
        } catch (SQLException e) {
            logReplaceAllError(e);
        }
    }

    /** Journalise les erreurs SQL de remplacement en limitant les répétitions identiques. */
    private synchronized void logReplaceAllError(SQLException error) {
        long now = System.currentTimeMillis();
        String message = error.getMessage() == null
                ? error.getClass().getSimpleName()
                : error.getMessage();
        if (!message.equals(lastReplaceAllErrorMessage)
                || now - lastReplaceAllErrorLogAt >= sqlErrorLogIntervalMs) {
            String repeated = suppressedReplaceAllErrors == 0
                    ? ""
                    : " (" + suppressedReplaceAllErrors + " occurrences identiques ignorées)";
            plugin.getLogger().log(Level.SEVERE, "Erreur SQL (replaceAll) : " + message + repeated, error);
            lastReplaceAllErrorMessage = message;
            lastReplaceAllErrorLogAt = now;
            suppressedReplaceAllErrors = 0;
        } else {
            suppressedReplaceAllErrors++;
        }
    }

    /** Réinitialise l'état d'erreur et signale la reprise de la synchronisation SQL. */
    private synchronized void logReplaceAllRecovery() {
        if (lastReplaceAllErrorMessage == null) return;
        if (suppressedReplaceAllErrors > 0) {
            plugin.getLogger().info("Synchronisation SQL rétablie après "
                    + (suppressedReplaceAllErrors + 1) + " échecs de replaceAll.");
        }
        lastReplaceAllErrorMessage = null;
        suppressedReplaceAllErrors = 0;
        lastReplaceAllErrorLogAt = 0;
    }

    /** Retourne le nom de guilde du joueur, ou une valeur vide s'il n'en a pas. */
    public Optional<String> getGuild(UUID uuid) {
        try (Connection c = database.connection();
             PreparedStatement ps = c.prepareStatement(
                     "SELECT guild_name FROM guild_members WHERE player_uuid = ?")) {
            ps.setString(1, uuid.toString());
            try (ResultSet rs = ps.executeQuery()) {
                return rs.next() ? Optional.of(rs.getString(1)) : Optional.empty();
            }
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (getGuild) : " + e.getMessage());
            return Optional.empty();
        }
    }

    /** Retire de la table tous les joueurs appartenant à la guilde indiquée. */
    public void removeGuild(String guildName) {
        execute("DELETE FROM guild_members WHERE guild_name = ?", guildName);
    }

    /** Met à jour le nom de guilde de tous ses membres. */
    public void renameGuild(String oldName, String newName) {
        execute("UPDATE guild_members SET guild_name = ? WHERE guild_name = ?", newName, oldName);
    }

    /** Exécute une requête SQL paramétrée et journalise les erreurs éventuelles. */
    private void execute(String sql, String... params) {
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            for (int i = 0; i < params.length; i++) ps.setString(i + 1, params[i]);
            ps.executeUpdate();
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (GuildSyncService) : " + e.getMessage());
        }
    }
}