<?php
require __DIR__ . '/../auth.php';
require_api_auth();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

try {
    $players = db()->query(
        'SELECT uuid, name, online FROM players ORDER BY online DESC, name ASC'
    )->fetchAll();

    echo json_encode($players, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
    error_log('Players list: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Impossible de charger la liste des joueurs.']);
}
