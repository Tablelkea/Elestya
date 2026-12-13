package org.elestya.plugins.listeners;

import org.bukkit.Bukkit;
import org.bukkit.event.EventHandler;
import org.bukkit.event.Listener;
import org.bukkit.event.player.PlayerJoinEvent;
import org.bukkit.event.player.PlayerQuitEvent;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.services.PlayerService;
import org.elestya.plugins.services.RankService;
import org.elestya.plugins.services.SanctionService;
import org.elestya.plugins.services.SanctionType;

import java.util.Objects;

public class PlayerEvents implements Listener {

    private final PlayerService playerService;
    private final Plugin plugin;
    private final RankService rankService;

    /** Initialise l'écouteur avec les services de joueurs et de grades. */
    public PlayerEvents(PlayerService playerService, RankService rankService, Plugin plugin) {
        this.playerService = Objects.requireNonNull(playerService);
        this.plugin = Objects.requireNonNull(plugin);
        this.rankService = rankService;
    }

    /** Enregistre de manière asynchrone l'arrivée du joueur dans la base de données. */
    @EventHandler
    public void onJoin(PlayerJoinEvent event){
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () ->{
                    playerService.sendPlayerStatus(event.getPlayer(), true);
                }
        );
    }

    /** Enregistre de manière asynchrone le départ du joueur dans la base de données. */
    @EventHandler
    public void onQuit(PlayerQuitEvent event){
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> playerService.sendPlayerStatus(event.getPlayer(), false));
    }


}
