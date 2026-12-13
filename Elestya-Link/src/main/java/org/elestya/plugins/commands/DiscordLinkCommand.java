package org.elestya.plugins.commands;

import fr.elestya.core.ElestyaCore;
import org.bukkit.command.Command;
import org.bukkit.command.CommandExecutor;
import org.bukkit.command.CommandSender;
import org.bukkit.entity.Player;
import org.elestya.plugins.database.Database;
import org.elestya.plugins.services.DiscordService;

import java.util.Objects;

public class DiscordLinkCommand implements CommandExecutor {

    private final Database database;
    private final DiscordService discordService;
    private final ElestyaCore core;

    /** Initialise la commande de liaison Discord avec ses services requis. */
    public DiscordLinkCommand(Database database, DiscordService discordService, ElestyaCore core) {
        this.database = Objects.requireNonNull(database);
        this.discordService = Objects.requireNonNull(discordService);
        this.core = Objects.requireNonNull(core);
    }

    /** Lance la procédure de liaison Discord pour le joueur qui exécute la commande. */
    @Override
    public boolean onCommand(CommandSender sender, Command cmd, String label, String[] args) {
        if (!(sender instanceof Player p)) return true;
        discordService.link(p);
        return true;
    }
}
