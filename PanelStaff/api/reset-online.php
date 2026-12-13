<?php
require __DIR__ . '/../auth.php';
require_api_auth();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

try {
    $st = db()->prepare("UPDATE players SET online = 0 WHERE online = 1");
    $st->execute();
    echo json_encode(['ok' => true, 'updated' => $st->rowCount()]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}