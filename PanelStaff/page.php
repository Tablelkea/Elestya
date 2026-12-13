<?php
/**
 * Sert les pages HTML du panel uniquement aux membres du staff connectés.
 * Inclus par index.php, players.php, player.php et projects.php.
 * Les fichiers .html eux-mêmes sont bloqués par .htaccess.
 */

require __DIR__ . '/auth.php';

$page = $panelPage ?? 'index';
if (!in_array($page, PANEL_PAGES, true)) {
    http_response_code(404);
    exit('Page introuvable');
}

// Adresse de retour après connexion
$query = $_GET;
$next = $page . '.php' . ($query ? '?' . http_build_query($query) : '');

try {
    $user = require_page_auth($next);
} catch (Throwable $e) {
    error_log('Auth: ' . $e->getMessage());
    http_response_code(500);
    exit('Erreur serveur');
}

// Pages réservées aux admins
if (!empty($panelAdminOnly) && !is_admin($user)) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    exit('<!DOCTYPE html><meta charset="utf-8"><title>Accès refusé</title>'
        . '<p style="font-family:sans-serif;padding:40px">Cette page est réservée aux admins. '
        . '<a href="index.php">Retour au dashboard</a></p>');
}

$html = file_get_contents(__DIR__ . '/' . $page . '.html');
if ($html === false) {
    http_response_code(500);
    exit('Erreur serveur');
}

// Infos de session lues par navbar.js / app.js
$panel = json_encode(
    ['user' => $user['username'], 'role' => $user['role'], 'csrf' => csrf_token()],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
);
$html = preg_replace(
    '/<head>/i',
    "<head>\n    <script>window.PANEL = $panel;</script>",
    $html,
    1
);

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
echo $html;
