<?php
/* Connexion SQLite. Les tables sont créées automatiquement à la première visite. */

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }

    $dossier = dirname(BASE_DE_DONNEES);
    if (!is_dir($dossier)) {
        mkdir($dossier, 0770, true);
    }

    $pdo = new PDO('sqlite:' . BASE_DE_DONNEES, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA journal_mode = WAL');

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            pseudo        TEXT NOT NULL UNIQUE COLLATE NOCASE,
            email         TEXT NOT NULL UNIQUE COLLATE NOCASE,
            mot_de_passe  TEXT NOT NULL,
            role          TEXT NOT NULL DEFAULT 'joueur',
            banni         INTEGER NOT NULL DEFAULT 0,
            cree_le       TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );
        CREATE TABLE IF NOT EXISTS notifications (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            utilisateur_id  INTEGER NOT NULL REFERENCES utilisateurs(id) ON DELETE CASCADE,
            message         TEXT NOT NULL,
            lien            TEXT,
            lue             INTEGER NOT NULL DEFAULT 0,
            cree_le         TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );
        CREATE TABLE IF NOT EXISTS dons (
            id              INTEGER PRIMARY KEY AUTOINCREMENT,
            utilisateur_id  INTEGER NOT NULL REFERENCES utilisateurs(id) ON DELETE CASCADE,
            pack_id         INTEGER NOT NULL,
            pack_nom        TEXT NOT NULL,
            montant         INTEGER NOT NULL,
            gems            INTEGER NOT NULL,
            statut          TEXT NOT NULL DEFAULT 'en_attente',
            note            TEXT,
            cree_le         TEXT NOT NULL DEFAULT (datetime('now', 'localtime')),
            maj_le          TEXT NOT NULL DEFAULT (datetime('now', 'localtime'))
        );
        CREATE TABLE IF NOT EXISTS tentatives_connexion (
            ip      TEXT NOT NULL,
            moment  INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_notif_user ON notifications(utilisateur_id, lue);
        CREATE INDEX IF NOT EXISTS idx_dons_user ON dons(utilisateur_id);
        CREATE INDEX IF NOT EXISTS idx_dons_statut ON dons(statut);
    ");

    return $pdo;
}

/* Envoie une notification à un joueur */
function notifier(int $utilisateurId, string $message, ?string $lien = null): void
{
    db()->prepare('INSERT INTO notifications (utilisateur_id, message, lien) VALUES (?, ?, ?)')
        ->execute([$utilisateurId, $message, $lien]);
}

/* Envoie une notification à tous les administrateurs */
function notifier_admins(string $message, ?string $lien = null): void
{
    $ids = db()->query("SELECT id FROM utilisateurs WHERE role = 'admin'")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($ids as $id) {
        notifier((int) $id, $message, $lien);
    }
}
