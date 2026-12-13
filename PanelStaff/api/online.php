<?php
require __DIR__ . '/../auth.php';
require_api_auth();
header('Content-Type: application/json; charset=utf-8');

try {
    $rows = db()->query(
        "SELECT name FROM players WHERE online = TRUE ORDER BY name"
    )->fetchAll();
    echo json_encode($rows);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}