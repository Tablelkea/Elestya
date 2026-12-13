package org.elestya.plugins.services;

import net.kyori.adventure.text.minimessage.MiniMessage;
import org.bukkit.Bukkit;
import org.bukkit.plugin.Plugin;

public class Broadcast {

    /** Programme l'envoi périodique du message de suggestion configuré. */
    public void broadcast(Plugin plugin) {
        long minutes = Math.max(1, plugin.getConfig().getLong("delay.broadcast", 10));
        String message = plugin.getConfig().getString("broadcast.message",
                "<bold><#d8d4e3>Une idée pour améliorer Eléstya ? Propose-la avec : "
                        + "<click:suggest_command:'/suggestion '>"
                        + "<hover:show_text:'<#d8d4e3>Clique pour écrire ta suggestion'>"
                        + "<u><#e5b723>/suggestion</#e5b723></u>"
                        + "</hover></click></bold>");
        Bukkit.getServer().getScheduler().runTaskTimerAsynchronously(plugin, () -> {
            plugin.getServer().broadcast(
                    PluginMessages.withPrefix(plugin, MiniMessage.miniMessage().deserialize(message))
            );
        }, minutes * 60L * 20L, minutes * 60L * 20L);
    }
}
