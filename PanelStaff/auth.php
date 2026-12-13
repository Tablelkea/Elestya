<?php
/**
 * Authentification du panel staff.
 *
 * - Sessions PHP (cookie HttpOnly, SameSite=Lax, Secure en HTTPS)
 * - Comptes stockés dans la table `panel_users` (mots de passe hachés avec password_hash)
 * - Limitation des tentatives de connexion par IP (table `panel_login_attempts`)
 */

require_once __DIR__ . '/config.php';

const AUTH_IDLE_TIMEOUT     = 2 * 60 * 60;   // déconnexion après 2 h d'inactivité
const AUTH_ABSOLUTE_TIMEOUT = 12 * 60 * 60;  // reconnexion obligatoire après 12 h
const AUTH_MAX_ATTEMPTS     = 5;             // échecs autorisés…
const AUTH_LOCK_WINDOW      = 15 * 60;       // …sur cette durée (secondes)

/** Pages HTML du panel (sans extension) servies par page.php. */
const PANEL_PAGES = ['index', 'players', 'player', 'projects', 'staff'];

/** Rôles des comptes du panel. Seuls les admins gèrent les comptes. */
const PANEL_ROLES = ['admin', 'staff'];

function auth_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

function auth_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('elestya_panel');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => auth_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function auth_ensure_tables(): void
{
    static $done = false;
    if ($done) {
        return;
    }

    db()->exec(
        "CREATE TABLE IF NOT EXISTS panel_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(32) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            last_login TIMESTAMP NULL DEFAULT NULL
        ) DEFAULT CHARSET=utf8mb4"
    );
    db()->exec(
        "CREATE TABLE IF NOT EXISTS panel_login_attempts (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            ip VARCHAR(45) NOT NULL,
            attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_attempts_ip (ip, attempted_at)
        ) DEFAULT CHARSET=utf8mb4"
    );

    // Ajout de la colonne "role" pour les installations existantes
    $hasRole = (int) db()->query(
        "SELECT COUNT(*) FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'panel_users' AND COLUMN_NAME = 'role'"
    )->fetchColumn();
    if ($hasRole === 0) {
        db()->exec("ALTER TABLE panel_users ADD COLUMN role VARCHAR(16) NOT NULL DEFAULT 'staff' AFTER password_hash");
    }

    // Il faut toujours au moins un admin : le plus ancien compte actif le devient.
    $admins = (int) db()->query("SELECT COUNT(*) FROM panel_users WHERE role = 'admin' AND active = 1")->fetchColumn();
    if ($admins === 0) {
        db()->exec("UPDATE panel_users SET role = 'admin' WHERE active = 1 ORDER BY id ASC LIMIT 1");
    }

    $done = true;
}

/** Utilisateur connecté (['id' => …, 'username' => …, 'role' => …]) ou null. */
function current_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }

    auth_start_session();
    $user = null;

    $id = $_SESSION['user_id'] ?? null;
    if (!$id) {
        return null;
    }

    $now = time();
    $idle = $now - (int) ($_SESSION['last_seen'] ?? 0);
    $age  = $now - (int) ($_SESSION['logged_in_at'] ?? 0);

    if ($idle > AUTH_IDLE_TIMEOUT || $age > AUTH_ABSOLUTE_TIMEOUT) {
        logout_user();
        return null;
    }

    auth_ensure_tables();

    // Vérifie que le compte existe toujours et n'a pas été désactivé.
    $st = db()->prepare("SELECT id, username, role FROM panel_users WHERE id = ? AND active = 1");
    $st->execute([$id]);
    $row = $st->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        logout_user();
        return null;
    }

    $_SESSION['last_seen'] = $now;
    $user = ['id' => (int) $row['id'], 'username' => $row['username'], 'role' => $row['role']];
    return $user;
}

function csrf_token(): string
{
    auth_start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool
{
    auth_start_session();
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function login_is_locked(): bool
{
    auth_ensure_tables();
    $st = db()->prepare(
        "SELECT COUNT(*) FROM panel_login_attempts
         WHERE ip = ? AND attempted_at > (NOW() - INTERVAL ? SECOND)"
    );
    $st->execute([client_ip(), AUTH_LOCK_WINDOW]);
    return (int) $st->fetchColumn() >= AUTH_MAX_ATTEMPTS;
}

/** Tente la connexion. Retourne true si les identifiants sont valides. */
function attempt_login(string $username, string $password): bool
{
    auth_ensure_tables();

    $st = db()->prepare("SELECT id, password_hash FROM panel_users WHERE username = ? AND active = 1");
    $st->execute([$username]);
    $row = $st->fetch(PDO::FETCH_ASSOC);

    // Hash factice pour que le temps de réponse soit le même si le compte n'existe pas.
    $hash = $row['password_hash'] ?? '$2y$10$zWVtNNiK6jSuk1N1SSw0Uua/5SC5wHP2bWDJAtMtM1ASJWyLuz8My';
    $valid = password_verify($password, $hash) && $row !== false;

    if (!$valid) {
        db()->prepare("INSERT INTO panel_login_attempts (ip) VALUES (?)")->execute([client_ip()]);
        // Nettoyage des vieilles tentatives
        db()->exec("DELETE FROM panel_login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)");
        return false;
    }

    if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
        db()->prepare("UPDATE panel_users SET password_hash = ? WHERE id = ?")
            ->execute([password_hash($password, PASSWORD_DEFAULT), $row['id']]);
    }

    db()->prepare("DELETE FROM panel_login_attempts WHERE ip = ?")->execute([client_ip()]);
    db()->prepare("UPDATE panel_users SET last_login = NOW() WHERE id = ?")->execute([$row['id']]);

    auth_start_session();
    session_regenerate_id(true);
    $_SESSION = [
        'user_id'      => (int) $row['id'],
        'logged_in_at' => time(),
        'last_seen'    => time(),
        'csrf'         => bin2hex(random_bytes(32)),
    ];
    return true;
}

function logout_user(): void
{
    auth_start_session();
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $params['path'],
        'secure'   => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Lax',
    ]);
    session_destroy();
}

/** Vérifie qu'une adresse de retour pointe bien vers une page du panel. */
function safe_next(?string $next): string
{
    $next = (string) $next;
    $pattern = '/^(' . implode('|', PANEL_PAGES) . ')\.php(\?[A-Za-z0-9_\-.%=&+]*)?$/';
    return preg_match($pattern, $next) ? $next : 'index.php';
}

/** À appeler en haut des pages : redirige vers login.php si non connecté. */
function require_page_auth(string $next = 'index.php'): array
{
    $user = current_user();
    if ($user === null) {
        header('Location: login.php?next=' . rawurlencode(safe_next($next)));
        exit;
    }
    return $user;
}

function is_admin(?array $user): bool
{
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

/** À appeler en haut des API : renvoie 401 JSON si non connecté. */
function require_api_auth(): array
{
    header('Cache-Control: no-store');

    try {
        $user = current_user();
    } catch (Throwable $e) {
        error_log('Auth: ' . $e->getMessage());
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Erreur serveur']);
        exit;
    }

    if ($user === null) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Non connecté']);
        exit;
    }

    // Les requêtes qui modifient des données doivent venir du panel lui-même.
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Origine refusée']);
            exit;
        }
    }

    return $user;
}
