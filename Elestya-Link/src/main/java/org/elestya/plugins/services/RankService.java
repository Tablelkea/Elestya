package org.elestya.plugins.services;

import fr.elestya.core.ElestyaCore;
import fr.elestya.core.grades.Grade;
import fr.elestya.core.grades.GradeManager;
import org.bukkit.entity.Player;
import org.bukkit.plugin.Plugin;
import org.elestya.plugins.database.Database;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.Statement;
import java.util.Objects;

public class RankService {

    private final Database database;
    private final Plugin plugin;
    private final GradeManager gradeManager;

    /** Initialise la gestion de l'historique des grades et crée la table correspondante. */
    public RankService(Database database, Plugin plugin, ElestyaCore core) {
        this.database = Objects.requireNonNull(database);
        this.plugin = Objects.requireNonNull(plugin);
        this.gradeManager = new GradeManager(Objects.requireNonNull(core));

        createRankHistoryTable();
    }

    /** Crée la table SQL qui conserve l'historique des grades attribués. */
    private void createRankHistoryTable() {
        String sql = """
            CREATE TABLE IF NOT EXISTS players_rank_history (
                id BIGINT AUTO_INCREMENT PRIMARY KEY,
                uuid VARCHAR(36) NOT NULL,
                `rank` VARCHAR(64) NOT NULL,
                CONSTRAINT fk_rank_history_player
                    FOREIGN KEY (uuid) REFERENCES players(uuid)
                    ON DELETE CASCADE
                    ON UPDATE CASCADE
            )
            """;

        try (Connection c = database.connection();
             Statement st = c.createStatement()) {
            st.executeUpdate(sql);
        } catch (Exception e) {
            plugin.getLogger().severe(
                    "Erreur SQL (createRankHistoryTable) : " + e.getMessage()
            );
        }
    }

    /** Ajoute une entrée à l'historique uniquement si le grade du joueur a changé. */
    private void setRank(Player player, Grade grade) {
        Objects.requireNonNull(player, "player ne peut pas être null");
        Objects.requireNonNull(grade, "grade ne peut pas être null");

        String selectSql = "SELECT `rank` FROM players_rank_history WHERE uuid = ? ORDER BY id DESC LIMIT 1";
        String insertSql = "INSERT INTO players_rank_history (uuid, `rank`) VALUES (?, ?)";
        try (Connection c = database.connection()) {
            String previousRank = null;
            try (PreparedStatement select = c.prepareStatement(selectSql)) {
                select.setString(1, player.getUniqueId().toString());
                try (var result = select.executeQuery()) {
                    if (result.next()) previousRank = result.getString(1);
                }
            }
            String currentRank = grade.getDisplayName();
            if (Objects.equals(previousRank, currentRank)) return;
            try (PreparedStatement insert = c.prepareStatement(insertSql)) {
                insert.setString(1, player.getUniqueId().toString());
                insert.setString(2, currentRank);
                insert.executeUpdate();
            }
        } catch (Exception e) {
            plugin.getLogger().severe(
                    "Erreur SQL (setRank) : " + e.getMessage()
            );
        }
    }

    /** Récupère le grade actuel du joueur et met à jour son historique en base. */
    public void updateRank(Player player){

        Objects.requireNonNull(player);
        Grade grade = gradeManager.getGrade(player.getUniqueId());

        setRank(player, grade);

    }
}
