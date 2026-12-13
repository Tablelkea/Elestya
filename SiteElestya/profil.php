<?php
require_once __DIR__ . '/inc/auth.php';
$u = exiger_connexion();

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $action = $_POST['action'] ?? '';
    $actuel = (string) ($_POST['mot_de_passe_actuel'] ?? '');

    if (!password_verify($actuel, $u['mot_de_passe'])) {
        $erreurs[] = 'Ton mot de passe actuel est incorrect.';
    } elseif ($action === 'email') {
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Cette adresse e-mail n\'est pas valide.';
        } else {
            $st = db()->prepare('SELECT COUNT(*) FROM utilisateurs WHERE email = ? AND id != ?');
            $st->execute([$email, $u['id']]);
            if ($st->fetchColumn()) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                db()->prepare('UPDATE utilisateurs SET email = ? WHERE id = ?')->execute([$email, $u['id']]);
                flash('ok', 'Ton adresse e-mail est mise à jour.');
                rediriger('profil.php');
            }
        }
    } elseif ($action === 'mot_de_passe') {
        $mdp  = (string) ($_POST['mot_de_passe'] ?? '');
        $mdp2 = (string) ($_POST['mot_de_passe2'] ?? '');
        if (mb_strlen($mdp) < 8) {
            $erreurs[] = 'Ton nouveau mot de passe doit faire au moins 8 caractères.';
        } elseif ($mdp !== $mdp2) {
            $erreurs[] = 'Les deux mots de passe ne sont pas identiques.';
        } else {
            db()->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?')
                ->execute([password_hash($mdp, PASSWORD_DEFAULT), $u['id']]);
            session_regenerate_id(true);
            flash('ok', 'Ton mot de passe est changé.');
            rediriger('profil.php');
        }
    }
}

$st = db()->prepare("SELECT COUNT(*) AS nb, COALESCE(SUM(CASE WHEN statut IN ('paye','gems_donnees') THEN montant END), 0) AS total FROM dons WHERE utilisateur_id = ?");
$st->execute([$u['id']]);
$stats = $st->fetch();

$titre = 'Profil';
$actif = 'profil';
require __DIR__ . '/inc/haut.php';
hero('Profil');
?>
<main class="cadre page-simple page-profil">
  <article class="wiki-article enneige">
    <?php if ($erreurs): ?>
      <div class="alert alert-erreur" role="alert"><ul><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="profil-tete">
      <img src="https://mc-heads.net/head/<?= e(ltrim($u['pseudo'], '.')) ?>/120.png" alt="" width="96" height="96">
      <div>
        <h2 class="sans-trait"><?= e($u['pseudo']) ?></h2>
        <p class="text-muted"><?= $u['role'] === 'admin' ? 'Administrateur' : 'Joueur' ?> · inscrit le <?= e(date_fr($u['cree_le'])) ?></p>
      </div>
    </div>

    <div class="tableau">
      <table>
        <tbody>
          <tr><th scope="row">Adresse e-mail</th><td><?= e($u['email']) ?></td></tr>
          <tr><th scope="row">Soutiens envoyés</th><td><?= (int) $stats['nb'] ?> <a href="paiements.php">voir l'historique</a></td></tr>
          <tr><th scope="row">Total reçu par le serveur</th><td><?= prix((int) $stats['total']) ?></td></tr>
        </tbody>
      </table>
    </div>

    <div class="profil-formulaires">
      <form method="post" class="formulaire">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="email">
        <h3>Changer d'adresse e-mail</h3>
        <label class="champ"><span>Nouvelle adresse e-mail</span><input type="email" name="email" required autocomplete="email"></label>
        <label class="champ"><span>Mot de passe actuel</span><input type="password" name="mot_de_passe_actuel" required autocomplete="current-password"></label>
        <button type="submit" class="btn">Changer l'e-mail</button>
      </form>

      <form method="post" class="formulaire">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="mot_de_passe">
        <h3>Changer de mot de passe</h3>
        <label class="champ"><span>Mot de passe actuel</span><input type="password" name="mot_de_passe_actuel" required autocomplete="current-password"></label>
        <label class="champ"><span>Nouveau mot de passe</span><input type="password" name="mot_de_passe" required minlength="8" autocomplete="new-password"></label>
        <label class="champ"><span>Confirme le nouveau mot de passe</span><input type="password" name="mot_de_passe2" required minlength="8" autocomplete="new-password"></label>
        <button type="submit" class="btn">Changer le mot de passe</button>
      </form>
    </div>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
