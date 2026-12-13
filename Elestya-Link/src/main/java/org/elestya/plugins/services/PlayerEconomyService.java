package org.elestya.plugins.services;

import fr.elestya.core.economy.EconomyManager;
import org.bukkit.entity.Player;
import org.elestya.plugins.database.Database;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.Statement;
import java.util.Collection;
import java.util.List;
import java.util.Objects;

public class PlayerEconomyService {

    private final Database database;
    private final EconomyManager manager;

    /** Initialise le service économique et crée la table des soldes des joueurs. */
    public PlayerEconomyService(Database database, EconomyManager manager) {
        this.database = database;
        this.manager = manager;

        createPlayerStatusTable();
    }

    /** Crée la table SQL qui conserve le solde de chaque joueur. */
    private void createPlayerStatusTable() {
        String sql = """
            CREATE TABLE IF NOT EXISTS players_economy (
                uuid VARCHAR(36) PRIMARY KEY,
                name VARCHAR(16) NOT NULL,
                money DOUBLE NOT NULL DEFAULT 0.0
            )""";
        try (Connection c = database.connection(); Statement st = c.createStatement()) {
            st.executeUpdate(sql);
        } catch (Exception e) {
            throw new RuntimeException(e);
        }
    }

    /** Met à jour en base le solde et le nom du joueur fourni. */
    public void updatePlayerMoney(Player player) {
        updatePlayersMoney(List.of(Objects.requireNonNull(player)));
    }

    /** Met à jour en lot les soldes et les noms des joueurs fournis. */
    public void updatePlayersMoney(Collection<? extends Player> players) {
        Objects.requireNonNull(players);
        if (players.isEmpty()) return;

        String sql = """
        INSERT INTO players_economy (uuid, name, money)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            money = VALUES(money)
        """;

        try (Connection c = database.connection();
             PreparedStatement st = c.prepareStatement(sql)) {
            for (Player player : players) {
                Objects.requireNonNull(player);
                st.setString(1, player.getUniqueId().toString());
                st.setString(2, player.getName());
                st.setDouble(3, manager.get(player.getUniqueId()));
                st.addBatch();
            }
            st.executeBatch();
        } catch (Exception e) {
            throw new RuntimeException(e);
        }
    }

}
