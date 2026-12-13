<?php
require __DIR__ . '/../auth.php';
$staff = require_api_auth();
header('Content-Type: application/json; charset=utf-8');

function ensureTable(): void
{
    db()->exec(
        "CREATE TABLE IF NOT EXISTS players_comments (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL,
            author VARCHAR(32) NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_comments_uuid (uuid)
        ) DEFAULT CHARSET=utf8mb4"
    );
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    ensureTable();

    // --- Suppression : DELETE ?id=123 ---
    if ($method === 'DELETE') {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Id invalide']);
            exit;
        }
        $st = db()->prepare("DELETE FROM players_comments WHERE id = ?");
        $st->execute([$id]);
        echo json_encode(['ok' => true]);
        exit;
    }

    // --- Lecture / ajout : on retrouve le joueur par pseudo ---
    $name = trim($_GET['name'] ?? '');
    if ($name === '' || strlen($name) > 255) {
        http_response_code(400);
        echo json_encode(['error' => 'Pseudo invalide']);
        exit;
    }

    $st = db()->prepare("SELECT uuid FROM players WHERE name = ?");
    $st->execute([$name]);
    $uuid = $st->fetchColumn();

    if ($uuid === false) {
        http_response_code(404);
        echo json_encode(['error' => 'Joueur introuvable']);
        exit;
    }

    if ($method === 'POST') {
        $body = json_decode(file_get_contents('php://input'), true) ?: [];
        $content = trim($body['content'] ?? '');
        // L'auteur est toujours le compte connecté (on ignore ce qu'envoie le navigateur)
        $author  = $staff['username'];

        if ($content === '' || mb_strlen($content) > 1000) {
            http_response_code(400);
            echo json_encode(['error' => 'Commentaire invalide (1 à 1000 caractères)']);
            exit;
        }
        if ($author === '' || mb_strlen($author) > 32) {
            http_response_code(400);
            echo json_encode(['error' => 'Auteur invalide']);
            exit;
        }

        $st = db()->prepare(
            "INSERT INTO players_comments (uuid, author, content) VALUES (?, ?, ?)"
        );
        $st->execute([$uuid, $author, $content]);
        http_response_code(201);
        echo json_encode(['ok' => true]);
        exit;
    }

    // GET
    $st = db()->prepare(
        "SELECT id, author, content, created_at
         FROM players_comments
         WHERE uuid = ?
         ORDER BY created_at DESC, id DESC
         LIMIT 100"
    );
    $st->execute([$uuid]);
    echo json_encode(
        $st->fetchAll(PDO::FETCH_ASSOC),
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}