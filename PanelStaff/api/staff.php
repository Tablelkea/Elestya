<?php
/**
 * Gestion des comptes du panel (réservé aux admins).
 *
 * GET                       → liste des comptes
 * POST {action: "create"}   → username, password, role
 * POST {action: "update"}   → id, username, role, active, password (facultatif)
 * POST {action: "delete"}   → id
 */

require __DIR__ . '/../auth.php';
$me = require_api_auth();
header('Content-Type: application/json; charset=utf-8');

function fail(int $code, string $message): void
{
    http_response_code($code);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_admin($me)) {
    fail(403, 'Réservé aux admins');
}

function listAccounts(): array
{
    $rows = db()->query(
        "SELECT id, username, role, active, created_at, last_login
         FROM panel_users ORDER BY role = 'admin' DESC, username ASC"
    )->fetchAll(PDO::FETCH_ASSOC);

    return array_map(static fn($r) => [
        'id'         => (int) $r['id'],
        'username'   => $r['username'],
        'role'       => $r['role'],
        'active'     => (bool) $r['active'],
        'created_at' => $r['created_at'],
        'last_login' => $r['last_login'],
    ], $rows);
}

function findAccount(int $id): array
{
    $st = db()->prepare("SELECT id, username, role, active FROM panel_users WHERE id = ?");
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        fail(404, 'Compte introuvable');
    }
    return $row;
}

/** Nombre d'admins actifs, en excluant éventuellement un compte. */
function activeAdmins(int $exceptId = 0): int
{
    $st = db()->prepare("SELECT COUNT(*) FROM panel_users WHERE role = 'admin' AND active = 1 AND id <> ?");
    $st->execute([$exceptId]);
    return (int) $st->fetchColumn();
}

function readUsername($value): string
{
    $username = trim((string) $value);
    if (!preg_match('/^[A-Za-z0-9_]{3,32}$/', $username)) {
        fail(400, 'Pseudo invalide : 3 à 32 caractères (lettres, chiffres, _)');
    }
    return $username;
}

function readPassword($value): string
{
    $password = (string) $value;
    if (strlen($password) < 10 || strlen($password) > 1024) {
        fail(400, 'Le mot de passe doit faire au moins 10 caractères');
    }
    return $password;
}

function readRole($value): string
{
    if (!is_string($value) || !in_array($value, PANEL_ROLES, true)) {
        fail(400, 'Rôle invalide');
    }
    return $value;
}

function usernameTaken(string $username, int $exceptId = 0): bool
{
    $st = db()->prepare("SELECT COUNT(*) FROM panel_users WHERE username = ? AND id <> ?");
    $st->execute([$username, $exceptId]);
    return (int) $st->fetchColumn() > 0;
}

try {
    auth_ensure_tables();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        echo json_encode(['me' => $me['id'], 'accounts' => listAccounts()], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method !== 'POST') {
        fail(405, 'Méthode non autorisée');
    }

    if (!csrf_check($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        fail(403, 'Session expirée, recharge la page');
    }

    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in)) {
        fail(400, 'Requête invalide');
    }

    $action = $in['action'] ?? '';
    $id = (int) ($in['id'] ?? 0);

    if ($action === 'create') {
        $username = readUsername($in['username'] ?? '');
        $password = readPassword($in['password'] ?? '');
        $role = readRole($in['role'] ?? 'staff');

        if (usernameTaken($username)) {
            fail(409, 'Ce pseudo est déjà utilisé');
        }

        db()->prepare("INSERT INTO panel_users (username, password_hash, role, active) VALUES (?, ?, ?, 1)")
            ->execute([$username, password_hash($password, PASSWORD_DEFAULT), $role]);

        http_response_code(201);
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($id <= 0) {
        fail(400, 'Identifiant invalide');
    }
    $account = findAccount($id);
    $isMe = $id === $me['id'];

    if ($action === 'update') {
        $username = readUsername($in['username'] ?? '');
        $role = readRole($in['role'] ?? '');
        $active = !empty($in['active']);
        $password = (string) ($in['password'] ?? '');
        if ($password !== '') {
            $password = readPassword($password);
        }

        if ($isMe && (!$active || $role !== 'admin')) {
            fail(400, 'Tu ne peux pas te retirer le rôle admin ni désactiver ton propre compte');
        }
        if (($role !== 'admin' || !$active) && $account['role'] === 'admin' && activeAdmins($id) === 0) {
            fail(400, 'Il doit rester au moins un admin actif');
        }
        if (usernameTaken($username, $id)) {
            fail(409, 'Ce pseudo est déjà utilisé');
        }

        db()->prepare("UPDATE panel_users SET username = ?, role = ?, active = ? WHERE id = ?")
            ->execute([$username, $role, $active ? 1 : 0, $id]);

        if ($password !== '') {
            db()->prepare("UPDATE panel_users SET password_hash = ? WHERE id = ?")
                ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
        }

        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'delete') {
        if ($isMe) {
            fail(400, 'Tu ne peux pas supprimer ton propre compte');
        }
        if ($account['role'] === 'admin' && activeAdmins($id) === 0) {
            fail(400, 'Il doit rester au moins un admin actif');
        }

        db()->prepare("DELETE FROM panel_users WHERE id = ?")->execute([$id]);
        echo json_encode(['ok' => true]);
        exit;
    }

    fail(400, 'Action inconnue');

} catch (Throwable $e) {
    error_log('Staff: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Erreur serveur']);
}
