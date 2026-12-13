package org.elestya.plugins.database;

import com.zaxxer.hikari.HikariConfig;
import com.zaxxer.hikari.HikariDataSource;

import java.sql.Connection;
import java.sql.SQLException;

public class Database {

    private HikariDataSource dataSource;

    /** Configure et ouvre le pool de connexions SQL. */
    public void connect(
            String host,
            int port,
            String db,
            String user,
            String password,
            int maximumPoolSize
    ) {
        if (maximumPoolSize < 1) {
            throw new IllegalArgumentException("La taille maximale du pool SQL doit être positive.");
        }
        HikariConfig dbconfig = new HikariConfig();

        dbconfig.setUsername(user);
        dbconfig.setPassword(password);
        dbconfig.setJdbcUrl("jdbc:mysql://" + host + ":" + port + "/" + db);
        dbconfig.setMaximumPoolSize(maximumPoolSize);
        dbconfig.setPoolName("Elestya-pool");
        this.dataSource = new HikariDataSource(dbconfig);
    }

    /** Retourne une connexion issue du pool SQL. */
    public Connection connection() throws SQLException {
        return this.dataSource.getConnection();
    }

    /** Ferme le pool de connexions lorsqu'il est encore ouvert. */
    public void close() {
        if(dataSource != null && !dataSource.isClosed())
            this.dataSource.close();
    }
}
