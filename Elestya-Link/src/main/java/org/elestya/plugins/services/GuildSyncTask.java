package org.elestya.plugins.services;

import org.bukkit.Bukkit;
import org.bukkit.configuration.ConfigurationSection;
import org.bukkit.configuration.file.YamlConfiguration;
import org.bukkit.plugin.Plugin;

import java.io.File;
import java.util.HashMap;
import java.util.Map;
import java.util.UUID;

public class GuildSyncTask {

    private final Plugin plugin;
    private final GuildSyncService service;
    private final File clansFile;

    /** Initialise la tâche avec le fichier source et le service de synchronisation SQL. */
    public GuildSyncTask(Plugin plugin, GuildSyncService service, File clansFile) {
        this.plugin = plugin;
        this.service = service;
        this.clansFile = clansFile;
    }

    /** Programme la lecture périodique du fichier des guildes selon la configuration. */
    public void start() {
        long initialDelay = Math.max(0, plugin.getConfig().getLong("guild-sync.initial-delay-seconds", 2)) * 20L;
        long period = Math.max(1, plugin.getConfig().getLong("guild-sync.interval-seconds", 10)) * 20L;
        Bukkit.getScheduler().runTaskTimerAsynchronously(plugin, this::sync, initialDelay, period);
    }

    private long lastModified = -1;

    /** Lit les guildes modifiées et remplace les associations conservées en base. */
    public synchronized void sync() {
        if (!clansFile.exists()) return;

        long modified = clansFile.lastModified();
        long settleMillis = Math.max(0, plugin.getConfig().getLong("guild-sync.file-settle-millis", 2000));
        if (System.currentTimeMillis() - modified < settleMillis) return;
        if (modified == lastModified) return;

        YamlConfiguration yaml = YamlConfiguration.loadConfiguration(clansFile);
        ConfigurationSection clans = yaml.getConfigurationSection("clans");

        Map<UUID, String> result = new HashMap<>();
        if (clans != null) {
            for (String key : clans.getKeys(false)) {
                ConfigurationSection clan = clans.getConfigurationSection(key);
                if (clan == null) continue;

                String name = clan.getString("name", key).replaceAll("[§&][0-9a-fk-orA-FK-OR]", "").trim();
                if (name.isEmpty()) continue;
                if (name.length() > 64) name = name.substring(0, 64);

                ConfigurationSection members = clan.getConfigurationSection("members");
                if (members == null) continue;
                for (String uuidStr : members.getKeys(false)) {
                    try {
                        result.put(UUID.fromString(uuidStr), name);
                    } catch (IllegalArgumentException ignored) { }
                }
            }
        }

        if (result.isEmpty()) service.clearAll();
        else service.replaceAll(result);

        lastModified = modified;
    }
}