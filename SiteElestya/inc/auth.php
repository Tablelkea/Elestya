<?php
/* Sessions, sécurité des formulaires (CSRF) et utilisateur connecté */

require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('elestya_session');
    session_start();
}

/* Échappe un texte pour l'afficher dans le HTML */
function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function rediriger(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Jeton CSRF : protège chaque formulaire contre les envois forgés ---------- */
function csrf_jeton(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_champ(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_jeton()) . '">';
}

function csrf_verifier(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_jeton(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Formulaire expiré. Recharge la page et réessaie.');
    }
}

/* ---------- Messages affichés une seule fois (après une redirection) ---------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function afficher_flash(): string
{
    $html = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $classe = $f['type'] === 'erreur' ? 'alert alert-erreur' : 'alert alert-ok';
        $html .= '<div class="' . $classe . '" role="status">' . e($f['message']) . '</div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ---------- Utilisateur connecté ---------- */
function utilisateur(): ?array
{
    static $u = false;
    if ($u !== false) {
        return $u;
    }
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $st = db()->prepare('SELECT * FROM utilisateurs WHERE id = ?');
        $st->execute([$_SESSION['uid']]);
        $u = $st->fetch() ?: null;
        // Compte supprimé ou banni : on coupe la session
        if (!$u || $u['banni']) {
            unset($_SESSION['uid']);
            $u = null;
        }
    }
    return $u;
}

function est_admin(): bool
{
    $u = utilisateur();
    return $u && $u['role'] === 'admin';
}

function connecter(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['uid'] = (int) $u['id'];
    // Les pseudos listés dans ADMINS restent administrateurs
    if (in_array(strtolower($u['pseudo']), array_map('strtolower', ADMINS), true) && $u['role'] !== 'admin') {
        db()->prepare("UPDATE utilisateurs SET role = 'admin' WHERE id = ?")->execute([$u['id']]);
    }
}

function exiger_connexion(string $racine = ''): array
{
    $u = utilisateur();
    if (!$u) {
        flash('erreur', 'Connecte-toi pour accéder à cette page.');
        rediriger($racine . 'connexion.php?retour=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
    }
    return $u;
}

function exiger_admin(): array
{
    $u = exiger_connexion('../');
    if ($u['role'] !== 'admin') {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
    return $u;
}

function nb_notifications_non_lues(): int
{
    $u = utilisateur();
    if (!$u) {
        return 0;
    }
    $st = db()->prepare('SELECT COUNT(*) FROM notifications WHERE utilisateur_id = ? AND lue = 0');
    $st->execute([$u['id']]);
    return (int) $st->fetchColumn();
}

/* N'accepte qu'un retour vers une page du site (pas vers un autre site) */
function retour_sur(string $url, string $defaut = 'index.php'): string
{
    if ($url === '' || !str_starts_with($url, '/') || str_starts_with($url, '//') || str_contains($url, '\\')) {
        return $defaut;
    }
    return $url;
}

function prix(int $centimes): string
{
    return ($centimes % 100 === 0 ? (string) ($centimes / 100) : number_format($centimes / 100, 2, ',', ' ')) . '€';
}

function date_fr(string $date): string
{
    $t = strtotime($date);
    $mois = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    return date('j', $t) . ' ' . $mois[(int) date('n', $t) - 1] . ' ' . date('Y', $t) . ' à ' . date('H:i', $t);
}
