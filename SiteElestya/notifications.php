<?php
require_once __DIR__ . '/inc/auth.php';
$u = exiger_connexion();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    if (($_POST['action'] ?? '') === 'tout_lu') {
        db()->prepare('UPDATE notifications SET lue = 1 WHERE utilisateur_id = ?')->execute([$u['id']]);
    } elseif (($_POST['action'] ?? '') === 'ouvrir') {
        // Marque comme lue puis ouvre le lien de la notification
        $st = db()->prepare('SELECT lien FROM notifications WHERE id = ? AND utilisateur_id = ?');
        $st->execute([(int) ($_POST['id'] ?? 0), $u['id']]);
        $lien = $st->fetchColumn();
        db()->prepare('UPDATE notifications SET lue = 1 WHERE id = ? AND utilisateur_id = ?')->execute([(int) ($_POST['id'] ?? 0), $u['id']]);
        // Seuls les liens vers une page du site sont suivis (ex. "paiements.php", "admin/dons.php")
        $sur = is_string($lien) && preg_match('#^[a-z0-9_-]+(/[a-z0-9_-]+)*\.php(\?[a-z0-9_=&-]*)?$#i', $lien);
        rediriger($sur ? $lien : 'notifications.php');
    }
    rediriger('notifications.php');
}

$st = db()->prepare('SELECT * FROM notifications WHERE utilisateur_id = ? ORDER BY id DESC LIMIT 100');
$st->execute([$u['id']]);
$notifs = $st->fetchAll();

$titre = 'Notifications';
$actif = 'notifications';
require __DIR__ . '/inc/haut.php';
hero('Notifications');
?>
<main class="cadre page-simple">
  <article class="wiki-article enneige">
    <?php if (!$notifs): ?>
      <p class="vide">Tu n'as aucune notification pour l'instant.</p>
    <?php else: ?>
      <?php if ($nonLues): ?>
        <form method="post" class="barre-actions">
          <?= csrf_champ() ?>
          <input type="hidden" name="action" value="tout_lu">
          <button type="submit" class="btn btn-discret">Tout marquer comme lu</button>
        </form>
      <?php endif; ?>
      <ul class="liste-notifs">
        <?php foreach ($notifs as $n): ?>
          <li class="<?= $n['lue'] ? '' : 'non-lue' ?>">
            <form method="post">
              <?= csrf_champ() ?>
              <input type="hidden" name="action" value="ouvrir">
              <input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
              <button type="submit">
                <span class="notif-texte"><?= e($n['message']) ?></span>
                <span class="notif-date"><?= e(date_fr($n['cree_le'])) ?></span>
              </button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
