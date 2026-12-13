
package org.elestya.plugins.listeners;

import org.bukkit.event.EventHandler;
import org.bukkit.event.Listener;
import org.bukkit.event.player.PlayerJoinEvent;
import org.bukkit.event.player.PlayerQuitEvent;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.services.PlayerSessionService;

import java.util.Objects;

public class PlayerSessionListener implements Listener {

    private final PlayerSessionService sessionService;

    /** Initialise le service de sessions et programme son actualisation périodique. */
    public PlayerSessionListener(
            Plugin plugin,
            PlayerSessionService sessionService
    ) {
        Objects.requireNonNull(plugin);
        this.sessionService = Objects.requireNonNull(sessionService);

        long heartbeatSeconds = Math.max(1, plugin.getConfig().getLong("sessions.heartbeat-interval-seconds", 60));
        long heartbeatTicks = heartbeatSeconds * 20L;
        plugin.getServer().getScheduler().runTaskTimer(
                plugin,
                sessionService::refreshOnlineSessions,
                heartbeatTicks,
                heartbeatTicks
        );
    }

    /** Enregistre l'ouverture d'une session lors de la connexion d'un joueur. */
    @EventHandler
    public void onJoin(PlayerJoinEvent event) {
        sessionService.recordJoin(
                event.getPlayer().getUniqueId(),
                event.getPlayer().getName()
        );
    }

    /** Enregistre la fermeture de la session lors de la déconnexion d'un joueur. */
    @EventHandler
    public void onQuit(PlayerQuitEvent event) {
        sessionService.recordQuit(event.getPlayer().getUniqueId());
    }
}
