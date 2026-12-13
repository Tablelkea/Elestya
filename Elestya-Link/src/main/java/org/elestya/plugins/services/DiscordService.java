package org.elestya.plugins.services;

import org.bukkit.entity.Player;
import org.bukkit.plugin.Plugin;
import net.kyori.adventure.text.Component;
import net.kyori.adventure.text.format.NamedTextColor;
import org.elestya.plugins.database.Database;

import java.security.SecureRandom;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import java.sql.SQLIntegrityConstraintViolationException;
import java.util.ArrayList;
import java.util.Collections;
import java.util.HashSet;
import java.util.List;
import java.util.Map;
import java.util.Objects;
import java.util.Set;
import java.util.UUID;
import java.util.concurrent.ConcurrentHashMap;

public class DiscordService {

    private static final String ALPHABET = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
    private static final int CODE_LENGTH = 6;
    private static final SecureRandom RANDOM = new SecureRandom();

    private final Database database;
    private final Plugin plugin;
    private final int maxAttempts;
    private final long codeTtlMillis;
    private final Map<UUID, Long> pending = new ConcurrentHashMap<>();

    /** Charge les paramètres de liaison Discord et prépare les tables SQL nécessaires. */
    public DiscordService(Database database, Plugin plugin) {
        this.database = Objects.requireNonNull(database);
        this.plugin = Objects.requireNonNull(plugin);
        this.maxAttempts = plugin.getConfig().getInt("discord.code-generation-attempts", 5);
        long ttlMinutes = plugin.getConfig().getLong("discord.code-expiration-minutes", 10);
        if (maxAttempts < 1 || ttlMinutes < 1 || ttlMinutes > Long.MAX_VALUE / 60_000L) {
            throw new IllegalArgumentException("Configuration Discord invalide.");
        }
        this.codeTtlMillis = ttlMinutes * 60_000L;
        createTables();
    }

    /** Crée les tables des codes temporaires et des comptes Discord liés. */
    private void createTables() {
        String links = "CREATE TABLE IF NOT EXISTS discord_links ("
                + "unique_id VARCHAR(36) PRIMARY KEY,"
                + "code VARCHAR(6) NOT NULL,"
                + "expiration_time BIGINT NOT NULL,"
                + "UNIQUE KEY uk_discord_links_code (code)"
                + ")";
        String accounts = "CREATE TABLE IF NOT EXISTS discord_accounts ("
                + "discord_id VARCHAR(20) PRIMARY KEY,"
                + "unique_id VARCHAR(36) NOT NULL UNIQUE,"
                + "mc_name VARCHAR(16),"
                + "linked_at BIGINT NOT NULL"
                + ")";
        try (Connection c = database.connection()) {
            for (String sql : new String[]{links, accounts}) {
                try (PreparedStatement st = c.prepareStatement(sql)) {
                    st.executeUpdate();
                }
            }
        } catch (SQLException e) {
            throw new RuntimeException(e);
        }
    }

    /** Génère et affiche au joueur un code temporaire pour lier son compte Discord. */
    public void link(Player player) {
        if (isLinked(player.getUniqueId())) {
            player.sendMessage(PluginMessages.withPrefix(plugin,
                    Component.text("Ton compte est déjà lié. Utilise ", NamedTextColor.YELLOW)
                            .append(Component.text("/unlink", NamedTextColor.GOLD))
                            .append(Component.text(" sur Discord pour le délier.", NamedTextColor.YELLOW))));
            return;
        }
        String code = createPendingLink(player.getUniqueId());
        pending.put(player.getUniqueId(), System.currentTimeMillis() + codeTtlMillis);
        player.sendMessage(PluginMessages.withPrefix(plugin, Component.text("Ton code : ", NamedTextColor.GREEN)
                .append(Component.text(code, NamedTextColor.YELLOW))
                .append(Component.text(" → tape ", NamedTextColor.GREEN))
                .append(Component.text("/link code:" + code, NamedTextColor.YELLOW))
                .append(Component.text(" sur Discord", NamedTextColor.GREEN))));
        player.sendMessage(PluginMessages.withPrefix(plugin,
                Component.text("Valable " + (codeTtlMillis / 60_000) + " minutes.", NamedTextColor.GRAY)));
    }

    /** Retourne les joueurs ayant validé leur liaison et retire les codes expirés de l'attente. */
    public Set<UUID> pollLinked() {
        long now = System.currentTimeMillis();
        pending.values().removeIf(expiry -> expiry < now);
        if (pending.isEmpty()) {
            return Set.of();
        }

        List<UUID> waiting = new ArrayList<>(pending.keySet());
        String placeholders = String.join(",", Collections.nCopies(waiting.size(), "?"));
        String sql = "SELECT unique_id FROM discord_accounts WHERE unique_id IN (" + placeholders + ")";

        Set<UUID> linked = new HashSet<>();
        try (Connection c = database.connection(); PreparedStatement st = c.prepareStatement(sql)) {
            for (int i = 0; i < waiting.size(); i++) {
                st.setString(i + 1, waiting.get(i).toString());
            }
            try (ResultSet rs = st.executeQuery()) {
                while (rs.next()) {
                    linked.add(UUID.fromString(rs.getString(1)));
                }
            }
        } catch (SQLException e) {
            throw new RuntimeException(e);
        }

        linked.forEach(pending::remove);
        return linked;
    }

    /** Confirme au joueur que son compte Minecraft est lié à Discord. */
    public void notifyLinked(Player player) {
        player.sendMessage(PluginMessages.withPrefix(plugin,
                Component.text("✔ Ton compte Minecraft est maintenant lié à Discord !", NamedTextColor.GREEN)));
    }

    /** Indique si l'identifiant Minecraft possède déjà une liaison Discord. */
    public boolean isLinked(UUID uniqueId) {
        String sql = "SELECT 1 FROM discord_accounts WHERE unique_id = ?";
        try (Connection c = database.connection(); PreparedStatement st = c.prepareStatement(sql)) {
            st.setString(1, uniqueId.toString());
            try (ResultSet rs = st.executeQuery()) {
                return rs.next();
            }
        } catch (SQLException e) {
            throw new RuntimeException(e);
        }
    }

    /** Remplace le code précédent du joueur et enregistre un nouveau code unique temporaire. */
    private String createPendingLink(UUID uniqueId) {
        try (Connection c = database.connection()) {
            String cleanup = "DELETE FROM discord_links WHERE unique_id = ? OR expiration_time < ?";
            try (PreparedStatement st = c.prepareStatement(cleanup)) {
                st.setString(1, uniqueId.toString());
                st.setLong(2, System.currentTimeMillis());
                st.executeUpdate();
            }

            String insert = "INSERT INTO discord_links (unique_id, code, expiration_time) VALUES (?, ?, ?)";
            for (int attempt = 0; attempt < maxAttempts; attempt++) {
                String code = generateCode();
                try (PreparedStatement st = c.prepareStatement(insert)) {
                    st.setString(1, uniqueId.toString());
                    st.setString(2, code);
                    st.setLong(3, System.currentTimeMillis() + codeTtlMillis);
                    st.executeUpdate();
                    return code;
                } catch (SQLIntegrityConstraintViolationException duplicate) {
                }
            }
            throw new IllegalStateException("Impossible de générer un code unique");
        } catch (SQLException e) {
            throw new RuntimeException(e);
        }
    }

    /** Génère un code aléatoire de la longueur configurée à partir de l'alphabet autorisé. */
    private static String generateCode() {
        StringBuilder sb = new StringBuilder(CODE_LENGTH);
        for (int i = 0; i < CODE_LENGTH; i++) {
            sb.append(ALPHABET.charAt(RANDOM.nextInt(ALPHABET.length())));
        }
        return sb.toString();
    }
}