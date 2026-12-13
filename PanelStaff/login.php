<?php
require __DIR__ . '/auth.php';

header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? null);
$error = '';
$username = '';

try {
    auth_ensure_tables();

    if (current_user() !== null) {
        header('Location: ' . $next);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (!csrf_check($_POST['csrf'] ?? null)) {
            $error = 'Session expirée, réessaie.';
        } elseif (login_is_locked()) {
            $error = 'Trop de tentatives. Réessaie dans quelques minutes.';
        } elseif ($username === '' || $password === '' || mb_strlen($username) > 32 || strlen($password) > 1024) {
            $error = 'Pseudo ou mot de passe incorrect.';
        } elseif (attempt_login($username, $password)) {
            header('Location: ' . $next);
            exit;
        } else {
            $error = 'Pseudo ou mot de passe incorrect.';
        }
    }
} catch (Throwable $e) {
    error_log('Login: ' . $e->getMessage());
    http_response_code(500);
    $error = 'Erreur serveur. Réessaie plus tard.';
}

$info = isset($_GET['logout']) && $error === '' ? 'Tu as été déconnecté.' : '';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion - Eléstya</title>
    <link id="theme-stylesheet" rel="stylesheet" href="style-light.css">
    <script>
        (function () {
            try {
                if (localStorage.getItem("elestya-theme") === "dark") {
                    document.getElementById("theme-stylesheet").setAttribute("href", "style-dark.css");
                }
            } catch (e) {
            }
        })();
    </script>
    <link rel="shortcut icon" href="https://xn--elstya-cva.fr/storage/img/favicon.png">
    <style>
        .login-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 36px 32px 32px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            color: var(--text);
            font-weight: 700;
            font-size: 1.15rem;
        }

        .login-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .login-brand small {
            display: block;
            color: var(--accent);
            font-size: 0.7rem;
            letter-spacing: 0.12em;
        }

        .login-card h1 {
            margin: 0 0 6px;
            font-size: 1.5rem;
            color: var(--text);
        }

        .login-card .login-intro {
            margin: 0 0 24px;
            color: var(--text-soft);
        }

        .login-form {
            display: grid;
            gap: 8px;
        }

        .login-form label {
            margin-top: 8px;
            color: var(--text-soft);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .login-form input {
            width: 100%;
        }

        .login-form button {
            width: 100%;
            margin-top: 18px;
            justify-content: center;
        }

        .login-message {
            margin: 0 0 16px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.92rem;
        }

        .login-message.is-error {
            background: rgba(220, 70, 90, 0.12);
            color: #c23a52;
            border: 1px solid rgba(220, 70, 90, 0.3);
        }

        .login-message.is-info {
            background: var(--accent-soft);
            color: var(--text);
            border: 1px solid var(--border);
        }
    </style>
</head>
<body>
<main class="login-page">
    <section class="login-card" aria-labelledby="login-title">
        <div class="login-brand">
            <img src="https://xn--elstya-cva.fr/assets/themes/elestya/img/logo.png?v1.2.13=" alt="">
            <span>Eléstya <small>ADMIN</small></span>
        </div>

        <h1 id="login-title">Connexion</h1>
        <p class="login-intro">Espace réservé au staff.</p>

        <?php if ($error !== ''): ?>
            <p class="login-message is-error" role="alert"><?= e($error) ?></p>
        <?php elseif ($info !== ''): ?>
            <p class="login-message is-info" role="status"><?= e($info) ?></p>
        <?php endif; ?>

        <form class="login-form" method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <label for="username">Pseudo</label>
            <input id="username" name="username" type="text" maxlength="32"
                   autocomplete="username" value="<?= e($username) ?>" required
                   <?= $username === '' ? 'autofocus' : '' ?>>

            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password"
                   autocomplete="current-password" required
                   <?= $username !== '' ? 'autofocus' : '' ?>>

            <button type="submit">Se connecter <span aria-hidden="true">→</span></button>
        </form>
    </section>
</main>
</body>
</html>
