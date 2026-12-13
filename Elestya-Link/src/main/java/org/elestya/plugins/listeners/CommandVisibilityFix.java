package org.elestya.plugins.listeners;

import org.bukkit.event.EventHandler;
import org.bukkit.event.EventPriority;
import org.bukkit.event.Listener;
import org.bukkit.event.player.PlayerCommandSendEvent;

import java.util.Set;

public class CommandVisibilityFix implements Listener {

    private static final java.util.Map<String, String> PUBLIC_COMMANDS = java.util.Map.of(
            "suggestion", "elestya.suggestion",
            "discordlink", "elestya.discordlink"
    );

    /** Ajoute à la liste visible les commandes publiques que le joueur peut utiliser. */
    @EventHandler(priority = EventPriority.HIGHEST)
    public void onCommandSend(PlayerCommandSendEvent event) {
        PUBLIC_COMMANDS.forEach((label, permission) -> {
            if (event.getPlayer().hasPermission(permission)) {
                event.getCommands().add(label);
            }
        });
    }
}