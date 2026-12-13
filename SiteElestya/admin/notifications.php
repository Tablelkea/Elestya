<?php
require_once __DIR__ . '/../inc/auth.php';
exiger_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $message = trim((string) ($_POST['message'] ?? ''));
    $cible   = trim((string) ($_POST['pseudo'] ?? ''));

    if ($message === '' || mb_strlen($message) > 300) {
        flash('erreur', 'Le message doit faire entre 1 et 300 caractères.');
    } elseif ($cible === '') {
        $ids = db()->query('SELECT id FROM utilisateurs WHERE banni = 0')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($ids as $id) {
            notifier((int) $id, $message);
        }
        flash('ok', 'Notification envoyée à ' . count($ids) . ' joueur' . (count($ids) > 1 ? 's' : '') . '.');
    } else {
        $st = db()->prepare('SELECT id, pseudo FROM utilisateurs WHERE pseudo = ?');
        $st->execute([$cible]);
        $j = $st->fetch();
        if ($j) {
            notifier((int) $j['id'], $message);
            flash('ok', 'Notification envoyée à ' . $j['pseudo'] . '.');
        } else {
            flash('erreur', 'Aucun compte avec le pseudo « ' . $cible . ' ».');
        }
    }
    rediriger('notifications.php');
}

$racine = '../';
$titre = 'Envoyer une notification';
$actif = 'admin';
require __DIR__ . '/../inc/haut.php';
hero('Notifications');
$page_admin = 'notifications';
?>
<main class="cadre wiki page-admin">
  <?php require __DIR__ . '/../inc/admin_menu.php'; ?>

  <article class="wiki-article enneige">
    <h2>Envoyer une notification</h2>
    <p>Elle apparaît sous la cloche, en haut du site, la prochaine fois que le joueur passe.</p>
    <form method="post" class="formulaire">
      <?= csrf_champ() ?>
      <label class="champ">
        <span>Pseudo</span>
        <input type="text" name="pseudo" placeholder="Laisse vide pour l'envoyer à tout le monde">
      </label>
      <label class="champ">
        <span>Message</span>
        <textarea name="message" rows="4" maxlength="300" required></textarea>
      </label>
      <button type="submit" class="btn">Envoyer</button>
    </form>
  </article>
</main>
<?php require __DIR__ . '/../inc/bas.php'; ?>
