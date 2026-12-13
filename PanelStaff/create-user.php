<?php
/**
 * Crée un compte staff, ou change le mot de passe d'un compte existant.
 * À lancer en ligne de commande uniquement :
 *
 *     php create-user.php <pseudo>
 *     php create-user.php <pseudo> --disable   (désactive le compte)
 *
 * Si la base n'est pas joignable depuis ta machine, le script affiche
 * la requête SQL à coller dans phpMyAdmin.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/config.php';

$username = $argv[1] ?? '';
if (!preg_match('/^[A-Za-z0-9_]{3,32}$/', $username)) {
    fwrite(STDERR, "Usage : php create-user.php <pseudo> [--disable]\n");
    fwrite(STDERR, "Le pseudo doit faire 3 à 32 caractères (lettres, chiffres, _).\n");
    exit(1);
}

if (in_array('--disable', $argv, true)) {
    $st = db()->prepare("UPDATE panel_users SET active = 0 WHERE username = ?");
    $st->execute([$username]);
    echo $st->rowCount() ? "Compte « $username » désactivé.\n" : "Compte introuvable.\n";
    exit;
}

function ask(string $prompt): string
{
    echo $prompt;
    // Masque la saisie sous Linux/macOS ; sous Windows le mot de passe reste visible.
    $hide = DIRECTORY_SEPARATOR === '/' && function_exists('shell_exec');
    if ($hide) shell_exec('stty -echo');
    $value = rtrim((string) fgets(STDIN), "\r\n");
    if ($hide) { shell_exec('stty echo'); echo "\n"; }
    return $value;
}

$password = ask('Mot de passe : ');
if (strlen($password) < 10) {
    fwrite(STDERR, "Le mot de passe doit faire au moins 10 caractères.\n");
    exit(1);
}
if ($password !== ask('Confirmer : ')) {
    fwrite(STDERR, "Les mots de passe ne correspondent pas.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO panel_users (username, password_hash, active) VALUES (?, ?, 1)
        ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), active = 1";

try {
    require __DIR__ . '/auth.php';
    auth_ensure_tables();
    db()->prepare($sql)->execute([$username, $hash]);
    echo "Compte « $username » enregistré.\n";
} catch (Throwable $e) {
    echo "Base injoignable (" . $e->getMessage() . ").\n";
    echo "Exécute cette requête dans phpMyAdmin (la table est créée au premier chargement de login.php) :\n\n";
    echo "INSERT INTO panel_users (username, password_hash, active) VALUES ('$username', '$hash', 1)\n";
    echo "  ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), active = 1;\n";
}
