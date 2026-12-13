<?php
require_once __DIR__ . '/inc/auth.php';

if (utilisateur()) {
    rediriger('profil.php');
}

$erreurs = [];
$pseudo = trim((string) ($_POST['pseudo'] ?? ''));
$email  = trim((string) ($_POST['email'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $mdp     = (string) ($_POST['mot_de_passe'] ?? '');
    $mdp2    = (string) ($_POST['mot_de_passe2'] ?? '');

    // Pseudo Minecraft : 3 à 16 caractères, lettres, chiffres, _ (un point devant pour les joueurs Bedrock)
    if (!preg_match('/^\.?[A-Za-z0-9_]{3,16}$/', $pseudo)) {
        $erreurs[] = 'Ton pseudo doit être ton pseudo Minecraft : 3 à 16 caractères, lettres, chiffres ou _.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'Cette adresse e-mail n\'est pas valide.';
    }
    if (mb_strlen($mdp) < 8) {
        $erreurs[] = 'Ton mot de passe doit faire au moins 8 caractères.';
    }
    if ($mdp !== $mdp2) {
        $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
    }

    if (!$erreurs) {
        $st = db()->prepare('SELECT pseudo, email FROM utilisateurs WHERE pseudo = ? OR email = ?');
        $st->execute([$pseudo, $email]);
        foreach ($st->fetchAll() as $existant) {
            if (strcasecmp($existant['pseudo'], $pseudo) === 0) {
                $erreurs[] = 'Ce pseudo a déjà un compte. Si c\'est le tien, connecte-toi.';
            }
            if (strcasecmp($existant['email'], $email) === 0) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
    }

    if (!$erreurs) {
        $role = in_array(strtolower($pseudo), array_map('strtolower', ADMINS), true) ? 'admin' : 'joueur';
        db()->prepare('INSERT INTO utilisateurs (pseudo, email, mot_de_passe, role) VALUES (?, ?, ?, ?)')
            ->execute([$pseudo, $email, password_hash($mdp, PASSWORD_DEFAULT), $role]);
        $id = (int) db()->lastInsertId();
        notifier($id, 'Bienvenue sur Eléstya, ' . $pseudo . ' ! Ton compte est créé.', 'profil.php');
        connecter(['id' => $id, 'pseudo' => $pseudo, 'role' => $role]);
        flash('ok', 'Ton compte est créé. Bienvenue sur Eléstya !');
        rediriger('profil.php');
    }
}

$titre = 'Inscription';
$actif = 'inscription';
require __DIR__ . '/inc/haut.php';
hero('Inscription', 'Crée ton compte Eléstya avec ton pseudo en jeu.');
?>
<main class="cadre page-simple page-formulaire">
  <article class="wiki-article enneige">
    <?php if ($erreurs): ?>
      <div class="alert alert-erreur" role="alert"><ul><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="post" class="formulaire" novalidate>
      <?= csrf_champ() ?>
      <label class="champ">
        <span>Pseudo en jeu</span>
        <input type="text" name="pseudo" value="<?= e($pseudo) ?>" required minlength="3" maxlength="17" autocomplete="username" autofocus>
        <small>Exactement comme dans Minecraft. Joueurs Bedrock : avec le point devant.</small>
      </label>
      <label class="champ">
        <span>Adresse e-mail</span>
        <input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email">
      </label>
      <label class="champ">
        <span>Mot de passe</span>
        <input type="password" name="mot_de_passe" required minlength="8" autocomplete="new-password">
        <small>Au moins 8 caractères.</small>
      </label>
      <label class="champ">
        <span>Confirme le mot de passe</span>
        <input type="password" name="mot_de_passe2" required minlength="8" autocomplete="new-password">
      </label>
      <button type="submit" class="btn btn-grand">Créer mon compte</button>
      <p class="formulaire-bas">Déjà un compte ? <a href="connexion.php">Connecte-toi</a></p>
    </form>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
