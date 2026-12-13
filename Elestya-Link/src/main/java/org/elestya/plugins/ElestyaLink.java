package org.elestya.plugins;

import fr.elestya.core.ElestyaCore;
import org.bukkit.Bukkit;
import org.bukkit.command.PluginCommand;
import org.bukkit.entity.Player;
import org.bukkit.plugin.PluginManager;
import org.bukkit.plugin.java.JavaPlugin;
import org.elestya.plugins.commands.DiscordLinkCommand;
import org.elestya.plugins.commands.SuggestionCommand;
import org.elestya.plugins.database.Database;
import org.elestya.plugins.listeners.CommandVisibilityFix;
import org.elestya.plugins.listeners.PlayerEvents;
import org.elestya.plugins.listeners.PlayerSessionListener;
import org.elestya.plugins.manager.SuggestionStaffManager;
import org.elestya.plugins.services.*;

import java.io.File;
import java.util.Set;
import java.util.UUID;

public final class ElestyaLink extends JavaPlugin {

    private static ElestyaLink instance;

    private Database database;
    private ElestyaCore core;

    private PlayerSessionService sessionService;
    private PlayerService playerService;
    private SanctionService sanctionService;
    private PlayerEconomyHistoryService playerEconomyHistoryService;
    private PlayerEconomyService playerEconomyService;
    private DiscordService discordService;
    private RankService rankService;
    private JobService jobService;
    private SuggestionService suggestionService;
    private SuggestionStaffManager suggestionStaffManager;
    private GuildSyncService guildSyncService;

    /** Initialise les dépendances, les commandes, les écouteurs et les tâches du plugin. */
    @Override
    public void onEnable() {
        instance = this;
        saveDefaultConfig();

        if (!loadCore() || !connectDatabase()) {
            getServer().getPluginManager().disablePlugin(this);
            return;
        }

        initServices();
        initTables();
        registerCommands();
        registerListeners();
        startTasks();

        new Broadcast().broadcast(this);
        getLogger().info("ElestyaLink activé avec succès !");
    }

    /** Arrête les services actifs et ferme la connexion à la base de données. */
    @Override
    public void onDisable() {
        if (sessionService != null) {
            sessionService.shutdown();
        }

        if (playerService != null) {
            for (Player player : Bukkit.getOnlinePlayers()) {
                playerService.sendPlayerStatus(player, false);
            }
        }

        if (database != null) {
            database.close();
        }
    }

    /** Vérifie que le plugin ElestyaCore est présent et activé. */
    private boolean loadCore() {
        core = (ElestyaCore) Bukkit.getPluginManager().getPlugin("ElestyaCore");
        if (core == null || !core.isEnabled()) {
            getLogger().severe("ElestyaCore est introuvable ou désactivé !");
            return false;
        }
        return true;
    }

    /** Ouvre la connexion SQL à partir des paramètres de configuration du plugin. */
    private boolean connectDatabase() {
        database = new Database();
        try {
            database.connect(
                    getConfig().getString("connection.host"),
                    getConfig().getInt("connection.port"),
                    getConfig().getString("connection.db"),
                    getConfig().getString("connection.username"),
                    getConfig().getString("connection.password"),
                    getConfig().getInt("database.pool.maximum-size", 10)
            );
            return true;
        } catch (Exception e) {
            getLogger().severe("Impossible de se connecter à la base de données : " + e.getMessage());
            return false;
        }
    }

    /** Construit les services du plugin et supprime les sanctions de débogage obsolètes. */
    private void initServices() {
        playerService = new PlayerService(database, this);
        sanctionService = new SanctionService(database, this);
        sessionService = new PlayerSessionService(database, this);

        playerEconomyHistoryService = new PlayerEconomyHistoryService(database);
        playerEconomyService = new PlayerEconomyService(database, core.getEconomyManager());

        discordService = new DiscordService(database, this);
        rankService = new RankService(database, this, core);
        jobService = new JobService(database, core, this);

        suggestionService = new SuggestionService(database, this);
        suggestionStaffManager = new SuggestionStaffManager(this, suggestionService, core);

        guildSyncService = new GuildSyncService(database, this, core);

        sanctionService.removeDebugSanction();
    }

    /** Crée les tables nécessaires puis démarre la synchronisation des guildes hors du thread principal. */
    private void initTables() {
        Bukkit.getScheduler().runTaskAsynchronously(this, () -> {
            suggestionService.createSeenTables();
            guildSyncService.createTable();
            String guildFileName = getConfig().getString("guild-sync.file", "clans.yml");
            new GuildSyncTask(this, guildSyncService, new File(core.getDataFolder(), guildFileName)).start();
        });
    }

    /** Associe les commandes déclarées dans la configuration à leurs exécutants. */
    private void registerCommands() {
        PluginCommand suggestion = getCommand("suggestion");
        if (suggestion == null) {
            getLogger().severe("La commande 'suggestion' n'est pas déclarée dans plugin.yml !");
            return;
        }
        SuggestionCommand suggestionExecutor = new SuggestionCommand(suggestionService, suggestionStaffManager, this, core);
        suggestion.setExecutor(suggestionExecutor);
        suggestion.setTabCompleter(suggestionExecutor);

        PluginCommand discordlink = getCommand("discordlink");
        if(discordlink == null) {
            getLogger().severe("La commande 'discordlink' n'est pas déclarée dans plugin.yml !");
            return;
        }

        DiscordLinkCommand discordExecutor = new DiscordLinkCommand(database, discordService, core);
        discordlink.setExecutor(discordExecutor);
    }

    /** Enregistre les écouteurs d'événements utilisés par le plugin. */
    private void registerListeners() {
        PluginManager pm = getServer().getPluginManager();
        pm.registerEvents(new PlayerEvents(playerService, rankService, this), this);
        pm.registerEvents(new PlayerSessionListener(this, sessionService), this);
        pm.registerEvents(new CommandVisibilityFix(), this);
        pm.registerEvents(suggestionStaffManager, this);
    }

    /** Démarre les tâches périodiques de synchronisation et de liaison Discord. */
    private void startTasks() {
        startSyncTask();
        startDiscordLinkTask();
    }

    /** Synchronise périodiquement les soldes, les grades et les métiers des joueurs connectés. */
    private void startSyncTask() {
        long period = Math.max(1, getConfig().getLong("delay.job", 30)) * 20L;

        Bukkit.getScheduler().runTaskTimerAsynchronously(this, () -> {
            Set<Player> onlinePlayers = Set.copyOf(Bukkit.getOnlinePlayers());
            playerEconomyService.updatePlayersMoney(onlinePlayers);
            for (Player player : onlinePlayers) {
                rankService.updateRank(player);
                jobService.savePlayerJobs(player.getUniqueId());
            }
        }, 0L, period);
    }

    /** Recherche les liaisons Discord validées et en informe les joueurs concernés. */
    private void startDiscordLinkTask() {
        long period = Math.max(1, getConfig().getLong("delay.discord", 10)) * 20L;
        long initialDelay = Math.max(0, getConfig().getLong("delay.discord-initial", 5)) * 20L;

        Bukkit.getScheduler().runTaskTimerAsynchronously(this, () -> {
            try {
                Set<UUID> linked = discordService.pollLinked();
                if (linked.isEmpty()) return;

                Bukkit.getScheduler().runTask(this, () -> {
                    for (UUID id : linked) {
                        Player player = Bukkit.getPlayer(id);
                        if (player != null) {
                            discordService.notifyLinked(player);
                        }
                    }
                });
            } catch (Exception e) {
                getLogger().warning("Vérification des liaisons Discord : " + e.getMessage());
            }
        }, initialDelay, period);
    }

    /** Retourne l'instance active du plugin. */
    public static ElestyaLink instance() { return instance; }

    /** Retourne le gestionnaire de base de données du plugin. */
    public Database database() { return database; }

    /** Retourne le service de suivi des sessions des joueurs. */
    public PlayerSessionService sessionService() { return sessionService; }

    /** Retourne le service de gestion des sanctions. */
    public SanctionService sanctionService() { return sanctionService; }

    /** Retourne le service de suivi des joueurs. */
    public PlayerService playerService() { return playerService; }

    /** Retourne le service d'historique de l'économie des joueurs. */
    public PlayerEconomyHistoryService playerEconomyHistoryService() { return playerEconomyHistoryService; }

    /** Retourne le service de liaison avec Discord. */
    public DiscordService discordService() { return discordService; }
}