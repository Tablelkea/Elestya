<?php
require_once __DIR__ . '/inc/auth.php';

$retour = retour_sur((string) ($_GET['retour'] ?? $_POST['retour'] ?? ''), 'profil.php');
if (utilisateur()) {
    rediriger($retour);
}

$erreur = null;
$identifiant = trim((string) ($_POST['identifiant'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'inconnue';

    // Anti force brute : 5 échecs maximum par quart d'heure et par adresse IP
    db()->prepare('DELETE FROM tentatives_connexion WHERE moment < ?')->execute([time() - 900]);
    $st = db()->prepare('SELECT COUNT(*) FROM tentatives_connexion WHERE ip = ?');
    $st->execute([$ip]);

    if ((int) $st->fetchColumn() >= 5) {
        $erreur = 'Trop de tentatives. Patiente un quart d\'heure avant de réessayer.';
    } else {
        $st = db()->prepare('SELECT * FROM utilisateurs WHERE pseudo = ? OR email = ?');
        $st->execute([$identifiant, $identifiant]);
        $u = $st->fetch();

        if ($u && password_verify((string) ($_POST['mot_de_passe'] ?? ''), $u['mot_de_passe'])) {
            if ($u['banni']) {
                $erreur = 'Ce compte est suspendu. Contacte le staff sur le Discord.';
            } else {
                if (password_needs_rehash($u['mot_de_passe'], PASSWORD_DEFAULT)) {
                    db()->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?')
                        ->execute([password_hash((string) $_POST['mot_de_passe'], PASSWORD_DEFAULT), $u['id']]);
                }
                db()->prepare('DELETE FROM tentatives_connexion WHERE ip = ?')->execute([$ip]);
                connecter($u);
                rediriger($retour);
            }
        } else {
            db()->prepare('INSERT INTO tentatives_connexion (ip, moment) VALUES (?, ?)')->execute([$ip, time()]);
            $erreur = 'Pseudo, e-mail ou mot de passe incorrect.';
        }
    }
}

$titre = 'Connexion';
$actif = 'connexion';
require __DIR__ . '/inc/haut.php';
hero('Connexion');
?>
<main class="cadre page-simple page-formulaire">
  <article class="wiki-article enneige">
    <?php if ($erreur): ?><div class="alert alert-erreur" role="alert"><?= e($erreur) ?></div><?php endif; ?>

    <form method="post" class="formulaire">
      <?= csrf_champ() ?>
      <input type="hidden" name="retour" value="<?= e($retour) ?>">
      <label class="champ">
        <span>Pseudo ou e-mail</span>
        <input type="text" name="identifiant" value="<?= e($identifiant) ?>" required autocomplete="username" autofocus>
      </label>
      <label class="champ">
        <span>Mot de passe</span>
        <input type="password" name="mot_de_passe" required autocomplete="current-password">
      </label>
      <button type="submit" class="btn btn-grand">Se connecter</button>
      <p class="formulaire-bas">Pas encore de compte ? <a href="inscription.php">Inscris-toi</a></p>
      <p class="formulaire-bas text-muted"><small>Mot de passe oublié ? Ouvre un ticket sur le <a href="<?= e(LIEN_DISCORD) ?>" target="_blank" rel="noopener">Discord</a>, le staff te le réinitialise.</small></p>
    </form>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
