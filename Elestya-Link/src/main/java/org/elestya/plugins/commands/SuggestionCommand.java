package org.elestya.plugins.commands;

import fr.elestya.core.ElestyaCore;
import net.kyori.adventure.text.Component;
import net.kyori.adventure.text.format.NamedTextColor;
import org.bukkit.Bukkit;
import org.bukkit.command.Command;
import org.bukkit.command.CommandExecutor;
import org.bukkit.command.CommandSender;
import org.bukkit.command.TabExecutor;
import org.bukkit.entity.Player;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.services.SuggestionService;
import org.elestya.plugins.services.PluginMessages;
import org.elestya.plugins.manager.SuggestionStaffManager;
import org.jetbrains.annotations.NotNull;

import java.util.ArrayList;
import java.util.List;

public class SuggestionCommand implements CommandExecutor, TabExecutor {

    private final SuggestionService suggestionService;
    private final SuggestionStaffManager staffManager;
    private final Plugin plugin;
    private final ElestyaCore core;

    /** Initialise la commande avec les services et gestionnaires nécessaires à son exécution. */
    public SuggestionCommand(SuggestionService service, SuggestionStaffManager staffManager,
                             Plugin plugin, ElestyaCore core) {
        this.suggestionService = service;
        this.staffManager = staffManager;
        this.plugin = plugin;
        this.core = core;
    }

    /** Traite les sous-commandes réservées au staff ou enregistre une nouvelle suggestion. */
    @Override
    public boolean onCommand(@NotNull CommandSender sender, @NotNull Command command,
                             @NotNull String label, @NotNull String @NotNull [] args) {
        if (!(sender instanceof Player player)) return true;

        if (args.length == 0) {
            player.sendMessage(PluginMessages.withPrefix(plugin,
                    Component.text("Usage : /suggestion <message>", NamedTextColor.RED)));
            return true;
        }

        if (core.isStaff(player)) {
            if (args.length == 1 && args[0].equalsIgnoreCase("list")) {
                staffManager.showUnseen(player);
                return true;
            }
            if (args.length == 2 && args[0].equalsIgnoreCase("view")) {
                staffManager.showByPlayer(player, args[1]);
                return true;
            }
            if (args.length == 2 && args[0].equalsIgnoreCase("show")) {
                try {
                    staffManager.showOne(player, Integer.parseInt(args[1]));
                } catch (NumberFormatException e) {
                    player.sendMessage(PluginMessages.withPrefix(plugin,
                            Component.text("ID invalide.", NamedTextColor.RED)));
                }
                return true;
            }
            if (args[0].equalsIgnoreCase("history")) {
                int maxCount = Math.max(1, plugin.getConfig().getInt("suggestion.max-history-results", 100));
                if (args.length != 2) {
                    player.sendMessage(PluginMessages.withPrefix(plugin,
                            Component.text("Usage : /suggestion history <nombre> (1-" + maxCount + ").",
                                    NamedTextColor.RED)));
                    return true;
                }

                int count;
                try {
                    count = Integer.parseInt(args[1]);
                } catch (NumberFormatException e) {
                    player.sendMessage(PluginMessages.withPrefix(plugin,
                            Component.text("Nombre invalide.", NamedTextColor.RED)));
                    return true;
                }
                if (count < 1 || count > maxCount) {
                    player.sendMessage(PluginMessages.withPrefix(plugin,
                            Component.text("Choisis un nombre entre 1 et " + maxCount + ".", NamedTextColor.RED)));
                    return true;
                }
                staffManager.showHistory(player, count);
                return true;
            }
        }

        String message = String.join(" ", args).trim();
        if (message.length() > suggestionService.getMaxMessageLength()) {
            player.sendMessage(PluginMessages.withPrefix(plugin, Component.text(
                    "Ta suggestion est trop longue (max " + suggestionService.getMaxMessageLength() + " caractères).",
                    NamedTextColor.RED)));
            return true;
        }
        if (message.length() < suggestionService.getMinMessageLength()) {
            player.sendMessage(PluginMessages.withPrefix(plugin, Component.text(
                    "Ta suggestion est trop courte (minimum " + suggestionService.getMinMessageLength() + " caractères).",
                    NamedTextColor.RED)));
            return true;
        }

        long wait = suggestionService.remainingCooldownSeconds(player.getUniqueId());
        if (wait > 0) {
            player.sendMessage(PluginMessages.withPrefix(plugin, Component.text(
                    "Attends encore " + wait + "s avant une nouvelle suggestion.", NamedTextColor.RED)));
            return true;
        }

        var uuid = player.getUniqueId();
        String name = player.getName();

        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            int id = suggestionService.createSuggestion(uuid, name, message);

            Component response = id > 0
                    ? Component.text("Suggestion envoyée !", NamedTextColor.GREEN)
                    : Component.text("Une erreur est survenue, réessaie plus tard.", NamedTextColor.RED);

            Bukkit.getScheduler().runTask(plugin,
                    () -> player.sendMessage(PluginMessages.withPrefix(plugin, response)));

            if (id > 0) {
                staffManager.notifyNewSuggestion(id, uuid, name);
            }
        });
        return true;
    }

    private static final List<String> STAFF_SUBCOMMANDS = List.of("list", "view", "show", "history");

    /** Propose aux membres du staff les sous-commandes et pseudos correspondant à leur saisie. */
    @Override
    public List<String> onTabComplete(@NotNull CommandSender sender, @NotNull Command command,
                                      @NotNull String alias, @NotNull String @NotNull [] args) {
        if (!(sender instanceof Player player) || !core.isStaff(player)) {
            return List.of();
        }

        if (args.length == 1) {
            String prefix = args[0].toLowerCase();
            List<String> result = new ArrayList<>();
            for (String sub : STAFF_SUBCOMMANDS) {
                if (sub.startsWith(prefix)) result.add(sub);
            }
            return result;
        }

        if (args.length == 2 && args[0].equalsIgnoreCase("view")) {
            String prefix = args[1].toLowerCase();
            List<String> result = new ArrayList<>();
            for (Player online : Bukkit.getOnlinePlayers()) {
                if (online.getName().toLowerCase().startsWith(prefix)) {
                    result.add(online.getName());
                }
            }
            return result;
        }

        return List.of();
    }
}