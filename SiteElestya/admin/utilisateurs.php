<?php
require_once __DIR__ . '/../inc/auth.php';
$moi = exiger_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $id     = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    $st = db()->prepare('SELECT * FROM utilisateurs WHERE id = ?');
    $st->execute([$id]);
    $cible = $st->fetch();

    if (!$cible) {
        flash('erreur', 'Ce compte n\'existe pas.');
    } elseif ((int) $cible['id'] === (int) $moi['id']) {
        flash('erreur', 'Tu ne peux pas modifier ton propre compte ici.');
    } elseif (in_array(strtolower($cible['pseudo']), array_map('strtolower', ADMINS), true)) {
        flash('erreur', $cible['pseudo'] . ' est administrateur dans la configuration du site (inc/config.php).');
    } else {
        switch ($action) {
            case 'admin':
                db()->prepare("UPDATE utilisateurs SET role = 'admin' WHERE id = ?")->execute([$id]);
                notifier($id, 'Tu es maintenant administrateur du site.', 'admin/index.php');
                flash('ok', $cible['pseudo'] . ' est maintenant administrateur.');
                break;
            case 'joueur':
                db()->prepare("UPDATE utilisateurs SET role = 'joueur' WHERE id = ?")->execute([$id]);
                flash('ok', $cible['pseudo'] . ' n\'est plus administrateur.');
                break;
            case 'bannir':
                db()->prepare('UPDATE utilisateurs SET banni = 1 WHERE id = ?')->execute([$id]);
                flash('ok', 'Le compte de ' . $cible['pseudo'] . ' est suspendu.');
                break;
            case 'debannir':
                db()->prepare('UPDATE utilisateurs SET banni = 0 WHERE id = ?')->execute([$id]);
                flash('ok', 'Le compte de ' . $cible['pseudo'] . ' est réactivé.');
                break;
            case 'mot_de_passe':
                // Mot de passe temporaire, à communiquer au joueur (ex. ticket Discord)
                $temp = substr(str_replace(['+', '/', '='], '', base64_encode(random_bytes(9))), 0, 10);
                db()->prepare('UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?')->execute([password_hash($temp, PASSWORD_DEFAULT), $id]);
                notifier($id, 'Ton mot de passe a été réinitialisé par le staff. Pense à le changer dans ton profil.', 'profil.php');
                flash('ok', 'Nouveau mot de passe temporaire de ' . $cible['pseudo'] . ' : ' . $temp . ' (affiché une seule fois)');
                break;
        }
    }
    rediriger('utilisateurs.php' . (isset($_POST['q']) && $_POST['q'] !== '' ? '?q=' . urlencode((string) $_POST['q']) : ''));
}

$q = trim((string) ($_GET['q'] ?? ''));
if ($q !== '') {
    $st = db()->prepare("SELECT * FROM utilisateurs WHERE pseudo LIKE ? ESCAPE '\\' OR email LIKE ? ESCAPE '\\' ORDER BY id DESC LIMIT 200");
    $motif = '%' . addcslashes($q, '%_\\') . '%';
    $st->execute([$motif, $motif]);
} else {
    $st = db()->query('SELECT * FROM utilisateurs ORDER BY id DESC LIMIT 200');
}
$liste = $st->fetchAll();

$racine = '../';
$titre = 'Utilisateurs';
$actif = 'admin';
require __DIR__ . '/../inc/haut.php';
hero('Utilisateurs');
$page_admin = 'utilisateurs';

$bouton = function (array $j, string $action, string $texte, string $classe = 'lien-bouton') use ($q): string {
    return '<form method="post">' . csrf_champ()
         . '<input type="hidden" name="id" value="' . (int) $j['id'] . '">'
         . '<input type="hidden" name="action" value="' . $action . '">'
         . '<input type="hidden" name="q" value="' . e($q) . '">'
         . '<button type="submit" class="' . $classe . '">' . $texte . '</button></form>';
};
?>
<main class="cadre wiki page-admin">
  <?php require __DIR__ . '/../inc/admin_menu.php'; ?>

  <article class="wiki-article enneige">
    <form method="get" class="recherche">
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un pseudo ou un e-mail" aria-label="Rechercher">
      <button type="submit" class="btn">Rechercher</button>
    </form>

    <?php if (!$liste): ?>
      <p class="vide">Aucun compte trouvé.</p>
    <?php else: ?>
      <div class="tableau">
        <table>
          <thead><tr><th>Pseudo</th><th>E-mail</th><th>Inscrit le</th><th>Rôle</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($liste as $j): ?>
            <tr<?= $j['banni'] ? ' class="ligne-bannie"' : '' ?>>
              <td><img class="avatar-mini" src="https://mc-heads.net/avatar/<?= e(ltrim($j['pseudo'], '.')) ?>/48.png" alt="" width="22" height="22"> <?= e($j['pseudo']) ?></td>
              <td><?= e($j['email']) ?></td>
              <td><?= e(date_fr($j['cree_le'])) ?></td>
              <td><?= $j['banni'] ? '<span class="statut statut--annule">Suspendu</span>' : ($j['role'] === 'admin' ? '<span class="statut statut--paye">Admin</span>' : 'Joueur') ?></td>
              <td class="actions">
                <?php if ((int) $j['id'] !== (int) $moi['id']): ?>
                  <?= $j['role'] === 'admin' ? $bouton($j, 'joueur', 'Retirer admin') : $bouton($j, 'admin', 'Rendre admin') ?>
                  <?= $j['banni'] ? $bouton($j, 'debannir', 'Réactiver') : $bouton($j, 'bannir', 'Suspendre') ?>
                  <?= $bouton($j, 'mot_de_passe', 'Réinitialiser le mot de passe') ?>
                <?php else: ?>
                  <span class="text-muted">C'est toi</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/../inc/bas.php'; ?>
