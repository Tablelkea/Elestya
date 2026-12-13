package org.elestya.plugins.manager;

import fr.elestya.core.ElestyaCore;
import net.kyori.adventure.text.Component;
import net.kyori.adventure.text.event.ClickEvent;
import net.kyori.adventure.text.event.HoverEvent;
import net.kyori.adventure.text.format.NamedTextColor;
import net.kyori.adventure.text.format.TextDecoration;
import org.bukkit.Bukkit;
import org.bukkit.entity.Player;
import org.bukkit.event.EventHandler;
import org.bukkit.event.Listener;
import org.bukkit.event.player.PlayerJoinEvent;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.services.PluginMessages;
import org.elestya.plugins.services.SuggestionService;
import org.elestya.plugins.services.SuggestionService.Suggestion;

import java.util.List;
import java.util.UUID;

public class SuggestionStaffManager implements Listener {

    private final Plugin plugin;
    private final SuggestionService service;
    private final ElestyaCore core;

    /** Initialise le gestionnaire des notifications et commandes de suggestions du staff. */
    public SuggestionStaffManager(Plugin plugin, SuggestionService service, ElestyaCore core) {
        this.plugin = plugin;
        this.service = service;
        this.core = core;
    }

    /** Informe un membre du staff des suggestions non lues à sa connexion. */
    @EventHandler
    public void onJoin(PlayerJoinEvent event) {
        Player player = event.getPlayer();
        if (!core.isStaff(player)) return;

        UUID uuid = player.getUniqueId();
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            service.ensureStaff(uuid);
            int count = service.getUnseen(uuid).size();
            if (count == 0) return;

            long notificationDelayTicks = Math.max(0,
                    plugin.getConfig().getLong("suggestion.staff-notification-delay-ticks", 40));
            Bukkit.getScheduler().runTaskLater(plugin, () -> {
                if (!player.isOnline()) return;
                String text = count == 1
                        ? "1 nouvelle suggestion a été créée durant votre absence, "
                        : count + " nouvelles suggestions ont été créées durant votre absence, ";
                player.sendMessage(PluginMessages.withPrefix(plugin, Component.text(text, NamedTextColor.YELLOW)
                        .append(button("[consulter]", "/suggestion list", "Afficher les suggestions non lues"))));
            }, notificationDelayTicks);
        });
    }

    /** Notifie les membres du staff connectés qu'une nouvelle suggestion a été créée. */
    public void notifyNewSuggestion(int ticketId, UUID author, String authorName) {
        Bukkit.getScheduler().runTask(plugin, () -> {
            for (Player staff : Bukkit.getOnlinePlayers()) {
                if (!core.isStaff(staff)) continue;

                if (staff.getUniqueId().equals(author)) {
                    continue;
                }

                staff.sendMessage(PluginMessages.withPrefix(plugin,
                        Component.text(authorName + " a envoyé une nouvelle suggestion : ", NamedTextColor.YELLOW)
                                .append(button("[voir]", "/suggestion show " + ticketId, "Lire la suggestion"))));
            }
        });
    }

    /** Affiche au membre du staff les suggestions qu'il n'a pas encore consultées. */
    public void showUnseen(Player staff) {
        UUID uuid = staff.getUniqueId();
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            service.ensureStaff(uuid);
            List<Suggestion> unseen = service.getUnseen(uuid);

            if (unseen.isEmpty()) {
                staff.sendMessage(Component.text("Aucune nouvelle suggestion.", NamedTextColor.GRAY));
                return;
            }

            staff.sendMessage(
                    Component.text("---- " + unseen.size() + " suggestion(s) non lue(s) ----", NamedTextColor.GOLD));
            for (Suggestion s : unseen) {
                sendSuggestion(staff, s, false);
            }
            service.markSeen(uuid, unseen.stream().map(Suggestion::id).toList());
        });
    }

    /** Affiche une suggestion par son identifiant ou indique qu'elle est introuvable. */
    public void showOne(Player staff, int ticketId) {
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            service.getSuggestion(ticketId).ifPresentOrElse(s -> {
                sendSuggestion(staff, s);
            }, () -> staff.sendMessage(PluginMessages.withPrefix(plugin,
                    Component.text("Suggestion introuvable.", NamedTextColor.RED))));
        });
    }

    /** Affiche une suggestion avec le préfixe standard du plugin. */
    private void sendSuggestion(Player to, Suggestion s) {
        sendSuggestion(to, s, true);
    }

    /** Envoie le titre et le contenu d'une suggestion, avec un préfixe optionnel. */
    private void sendSuggestion(Player to, Suggestion s, boolean withPrefix) {
        Component heading = Component.text("Suggestion de " + s.author(), NamedTextColor.GOLD)
                .append(Component.text(" (" + service.reference(s.id()) + ")", NamedTextColor.DARK_GRAY));
        Component message = Component.text(s.message(), NamedTextColor.WHITE);
        to.sendMessage(withPrefix ? PluginMessages.withPrefix(plugin, heading) : heading);
        to.sendMessage(withPrefix ? PluginMessages.withPrefix(plugin, message) : message);
    }

    /** Crée un composant cliquable qui exécute une commande et affiche une aide au survol. */
    private Component button(String label, String command, String hover) {
        return Component.text(label, NamedTextColor.GREEN, TextDecoration.BOLD)
                .clickEvent(ClickEvent.runCommand(command))
                .hoverEvent(HoverEvent.showText(Component.text(hover, NamedTextColor.GRAY)));
    }

    /** Affiche les suggestions récentes soumises sous le pseudo indiqué. */
    public void showByPlayer(Player staff, String playerName) {
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            int maxResults = Math.max(1, plugin.getConfig().getInt("suggestion.max-player-results", 20));
            List<Suggestion> list = service.getByAuthor(playerName, maxResults);

            if (list.isEmpty()) {
                staff.sendMessage(PluginMessages.withPrefix(plugin,
                        Component.text("Aucune suggestion trouvée pour " + playerName + ".", NamedTextColor.GRAY)));
                return;
            }

            staff.sendMessage(PluginMessages.withPrefix(plugin, Component.text("---- " + list.size() + " suggestion(s) de "
                    + list.get(0).author() + " ----", NamedTextColor.GOLD)));
            for (Suggestion s : list) {
                sendSuggestion(staff, s);
            }
        });
    }

    /** Affiche les dernières suggestions du projet selon le nombre demandé. */
    public void showHistory(Player staff, int count) {
        Bukkit.getScheduler().runTaskAsynchronously(plugin, () -> {
            List<Suggestion> history = service.getLatest(count);
            if (history.isEmpty()) {
                staff.sendMessage(PluginMessages.withPrefix(plugin,
                        Component.text("Aucune suggestion trouvée.", NamedTextColor.GRAY)));
                return;
            }

            staff.sendMessage(PluginMessages.withPrefix(plugin, Component.text(
                    "---- " + history.size() + " dernière(s) suggestion(s) ----", NamedTextColor.GOLD)));
            for (Suggestion suggestion : history) {
                sendSuggestion(staff, suggestion);
            }
        });
    }
}