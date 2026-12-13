package org.elestya.plugins.services;

import org.bukkit.plugin.Plugin;
import org.elestya.plugins.database.Database;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.sql.Statement;
import java.util.*;
import java.util.concurrent.ConcurrentHashMap;

public class SuggestionService {

    public record Suggestion(int id, String author, String message) {}

    private final Database database;
    private final Plugin plugin;
    private final String project;
    private final int maxTitleLength;
    private final int maxMessageLength;
    private final int minMessageLength;
    private final String state;
    private final String labels;
    private final long cooldownMillis;
    private final Map<UUID, Long> lastSuggestion = new ConcurrentHashMap<>();

    /** Charge les paramètres de suggestion et vérifie leur cohérence. */
    public SuggestionService(Database database, Plugin plugin) {
        this.database = Objects.requireNonNull(database);
        this.plugin = Objects.requireNonNull(plugin);
        this.project = plugin.getConfig().getString("suggestion.project", "SRV");
        this.maxTitleLength = plugin.getConfig().getInt("suggestion.max-title-length", 120);
        this.maxMessageLength = plugin.getConfig().getInt("suggestion.max-message-length", 1000);
        this.minMessageLength = plugin.getConfig().getInt("suggestion.min-message-length", 10);
        this.state = plugin.getConfig().getString("suggestion.state", "minecraft");
        this.labels = plugin.getConfig().getString("suggestion.labels", "suggestion");
        long cooldownSeconds = plugin.getConfig().getLong("suggestion.cooldown-seconds", 60);

        if (project == null || project.isBlank() || state == null || labels == null
                || maxTitleLength < 1 || maxTitleLength > 120 || maxMessageLength < 1 || minMessageLength < 0
                || minMessageLength > maxMessageLength || cooldownSeconds < 0
                || cooldownSeconds > Long.MAX_VALUE / 1000) {
            throw new IllegalArgumentException("Configuration suggestion invalide.");
        }
        this.cooldownMillis = cooldownSeconds * 1000L;
    }

    /** Retourne la longueur maximale autorisée pour le texte d'une suggestion. */
    public int getMaxMessageLength() { return maxMessageLength; }

    /** Retourne la longueur minimale requise pour le texte d'une suggestion. */
    public int getMinMessageLength() { return minMessageLength; }

    /** Crée les tables qui suivent les membres du staff et leurs suggestions consultées. */
    public void createSeenTables() {
        try (Connection c = database.connection(); Statement st = c.createStatement()) {
            st.executeUpdate("CREATE TABLE IF NOT EXISTS suggestion_staff ("
                    + "staff_uuid CHAR(36) NOT NULL PRIMARY KEY, "
                    + "baseline_id INT NOT NULL)");
            st.executeUpdate("CREATE TABLE IF NOT EXISTS suggestion_seen ("
                    + "staff_uuid CHAR(36) NOT NULL, "
                    + "ticket_id INT NOT NULL, "
                    + "PRIMARY KEY (staff_uuid, ticket_id))");
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (createSeenTables) : " + e.getMessage());
        }
    }

    /** Retourne le délai restant avant qu'un joueur puisse soumettre une autre suggestion. */
    public long remainingCooldownSeconds(UUID player) {
        Long last = lastSuggestion.get(player);
        if (last == null) return 0;
        long remaining = cooldownMillis - (System.currentTimeMillis() - last);
        return remaining > 0 ? (remaining + 999) / 1000 : 0;
    }

    /** Crée un ticket de suggestion et retourne son identifiant ou -1 en cas d'échec. */
    public int createSuggestion(UUID player, String playerName, String message) {
        Objects.requireNonNull(player);
        if (playerName == null || playerName.isBlank() || message == null || message.isBlank()) {
            return -1;
        }

        String title = truncate(playerName.trim(), maxTitleLength);
        String description = truncate(message.trim(), maxMessageLength);

        String sql = "INSERT INTO project_tickets (title, description, state, project, labels) "
                + "VALUES (?, ?, ?, ?, ?)";

        try (Connection c = database.connection();
             PreparedStatement ps = c.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) {
            ps.setString(1, title);
            ps.setString(2, description);
            ps.setString(3, state);
            ps.setString(4, project);
            ps.setString(5, labels);
            ps.executeUpdate();

            try (ResultSet keys = ps.getGeneratedKeys()) {
                if (keys.next()) {
                    lastSuggestion.put(player, System.currentTimeMillis());
                    return keys.getInt(1);
                }
            }
            plugin.getLogger().severe("Suggestion enregistrée mais id non retourné (createSuggestion)");
            lastSuggestion.put(player, System.currentTimeMillis());
            return -1;
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (createSuggestion) : " + e.getMessage());
            return -1;
        }
    }

    /** Formate l'identifiant du ticket avec la référence du projet. */
    public String reference(int ticketId) {
        return project + "-" + ticketId;
    }

    /** Limite une chaîne à la longueur maximale indiquée. */
    private static String truncate(String s, int max) {
        return s.length() <= max ? s : s.substring(0, max);
    }

    /** Enregistre le membre du staff et l'identifiant initial des tickets à consulter. */
    public void ensureStaff(UUID staff) {
        String sql = "INSERT IGNORE INTO suggestion_staff (staff_uuid, baseline_id) "
                + "SELECT ?, COALESCE(MAX(id), 0) FROM project_tickets WHERE project = ?";
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            ps.setString(1, staff.toString());
            ps.setString(2, project);
            ps.executeUpdate();
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (ensureStaff) : " + e.getMessage());
        }
    }

    /** Retourne les suggestions postérieures au seuil que le membre du staff n'a pas encore vues. */
    public List<Suggestion> getUnseen(UUID staff) {
        String sql = "SELECT t.id, t.title, t.description FROM project_tickets t "
                + "JOIN suggestion_staff st ON st.staff_uuid = ? "
                + "WHERE t.project = ? AND t.id > st.baseline_id "
                + "AND NOT EXISTS (SELECT 1 FROM suggestion_seen s "
                + "                WHERE s.staff_uuid = ? AND s.ticket_id = t.id) "
                + "ORDER BY t.id";
        List<Suggestion> result = new ArrayList<>();
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            ps.setString(1, staff.toString());
            ps.setString(2, project);
            ps.setString(3, staff.toString());
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    result.add(new Suggestion(rs.getInt(1), rs.getString(2), rs.getString(3)));
                }
            }
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (getUnseen) : " + e.getMessage());
        }
        return result;
    }

    /** Recherche une suggestion du projet par son identifiant de ticket. */
    public Optional<Suggestion> getSuggestion(int id) {
        String sql = "SELECT id, title, description FROM project_tickets WHERE id = ? AND project = ?";
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            ps.setInt(1, id);
            ps.setString(2, project);
            try (ResultSet rs = ps.executeQuery()) {
                if (rs.next()) {
                    return Optional.of(new Suggestion(rs.getInt(1), rs.getString(2), rs.getString(3)));
                }
            }
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (getSuggestion) : " + e.getMessage());
        }
        return Optional.empty();
    }

    /** Marque comme consultés les tickets indiqués par le membre du staff. */
    public void markSeen(UUID staff, Collection<Integer> ticketIds) {
        if (ticketIds.isEmpty()) return;
        String sql = "INSERT IGNORE INTO suggestion_seen (staff_uuid, ticket_id) VALUES (?, ?)";
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            for (int id : ticketIds) {
                ps.setString(1, staff.toString());
                ps.setInt(2, id);
                ps.addBatch();
            }
            ps.executeBatch();
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (markSeen) : " + e.getMessage());
        }
    }

    /** Retourne les suggestions récentes d'un joueur dans l'ordre chronologique. */
    public List<Suggestion> getByAuthor(String playerName, int limit) {
        String sql = "SELECT id, title, description FROM project_tickets "
                + "WHERE project = ? AND title = ? ORDER BY id DESC LIMIT ?";
        List<Suggestion> result = new ArrayList<>();
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            ps.setString(1, project);
            ps.setString(2, playerName);
            ps.setInt(3, limit);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    result.add(new Suggestion(rs.getInt(1), rs.getString(2), rs.getString(3)));
                }
            }
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (getByAuthor) : " + e.getMessage());
        }
        Collections.reverse(result);
        return result;
    }

    /** Retourne les dernières suggestions du projet de la plus récente à la plus ancienne. */
    public List<Suggestion> getLatest(int limit) {
        String sql = "SELECT id, title, description FROM project_tickets "
                + "WHERE project = ? ORDER BY id DESC LIMIT ?";
        List<Suggestion> result = new ArrayList<>();
        try (Connection c = database.connection(); PreparedStatement ps = c.prepareStatement(sql)) {
            ps.setString(1, project);
            ps.setInt(2, limit);
            try (ResultSet rs = ps.executeQuery()) {
                while (rs.next()) {
                    result.add(new Suggestion(rs.getInt(1), rs.getString(2), rs.getString(3)));
                }
            }
        } catch (SQLException e) {
            plugin.getLogger().severe("Erreur SQL (getLatest) : " + e.getMessage());
        }
        return result;
    }
}