<?php
require_once __DIR__ . '/../inc/auth.php';
exiger_admin();

$filtre = (string) ($_GET['statut'] ?? $_POST['filtre'] ?? '');
if ($filtre !== '' && !isset(STATUTS_DON[$filtre])) {
    $filtre = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $action = $_POST['action'] ?? '';

    if ($action === 'statut') {
        $id     = (int) ($_POST['id'] ?? 0);
        $statut = (string) ($_POST['statut'] ?? '');
        $st = db()->prepare('SELECT d.*, u.pseudo FROM dons d JOIN utilisateurs u ON u.id = d.utilisateur_id WHERE d.id = ?');
        $st->execute([$id]);
        $don = $st->fetch();

        if ($don && isset(STATUTS_DON[$statut])) {
            db()->prepare("UPDATE dons SET statut = ?, maj_le = datetime('now', 'localtime') WHERE id = ?")->execute([$statut, $id]);
            $messages = [
                'paye'         => 'Ton soutien ' . $don['pack_nom'] . ' est bien reçu. Merci du fond du cœur ! Tes gems arrivent en jeu.',
                'gems_donnees' => 'Tes ' . $don['gems'] . ' gems du pack ' . $don['pack_nom'] . ' sont en jeu. Merci pour ton soutien !',
                'annule'       => 'Ta demande de soutien ' . $don['pack_nom'] . ' a été annulée.',
            ];
            if (isset($messages[$statut])) {
                notifier((int) $don['utilisateur_id'], $messages[$statut], 'paiements.php');
            }
            flash('ok', 'Soutien n°' . $id . ' de ' . $don['pseudo'] . ' : ' . STATUTS_DON[$statut] . '.');
        }
    } elseif ($action === 'ajouter') {
        // Don enregistré à la main (ex. réglé directement via un ticket Discord)
        $pseudo = trim((string) ($_POST['pseudo'] ?? ''));
        $pack   = (int) ($_POST['pack'] ?? 0);
        $st = db()->prepare('SELECT id, pseudo FROM utilisateurs WHERE pseudo = ?');
        $st->execute([$pseudo]);
        $joueur = $st->fetch();
        if (!$joueur) {
            flash('erreur', 'Aucun compte avec le pseudo « ' . $pseudo . ' ». Le joueur doit d\'abord s\'inscrire sur le site.');
        } elseif (!isset(PACKS[$pack])) {
            flash('erreur', 'Choisis un pack.');
        } else {
            db()->prepare("INSERT INTO dons (utilisateur_id, pack_id, pack_nom, montant, gems, statut, note) VALUES (?, ?, ?, ?, ?, 'paye', ?)")
                ->execute([$joueur['id'], $pack, PACKS[$pack]['nom'], PACKS[$pack]['prix'], PACKS[$pack]['gems'], trim((string) ($_POST['note'] ?? '')) ?: null]);
            notifier((int) $joueur['id'], 'Ton soutien ' . PACKS[$pack]['nom'] . ' est bien reçu. Merci du fond du cœur ! Tes gems arrivent en jeu.', 'paiements.php');
            flash('ok', 'Soutien ' . PACKS[$pack]['nom'] . ' enregistré pour ' . $joueur['pseudo'] . '.');
        }
    }
    rediriger('dons.php' . ($filtre ? '?statut=' . urlencode($filtre) : ''));
}

$sql = 'SELECT d.*, u.pseudo FROM dons d JOIN utilisateurs u ON u.id = d.utilisateur_id';
if ($filtre) {
    $st = db()->prepare($sql . ' WHERE d.statut = ? ORDER BY d.id DESC LIMIT 300');
    $st->execute([$filtre]);
} else {
    $st = db()->query($sql . ' ORDER BY d.id DESC LIMIT 300');
}
$dons = $st->fetchAll();

$racine = '../';
$titre = 'Soutiens';
$actif = 'admin';
require __DIR__ . '/../inc/haut.php';
hero('Soutiens');
$page_admin = 'dons';

// Étape suivante proposée pour chaque statut
$suivant = [
    'en_attente' => ['paye', 'Marquer payé'],
    'paye'       => ['gems_donnees', 'Gems données'],
];
?>
<main class="cadre wiki page-admin">
  <?php require __DIR__ . '/../inc/admin_menu.php'; ?>

  <article class="wiki-article enneige">
    <nav class="filtres" aria-label="Filtrer par statut">
      <a href="dons.php"<?= $filtre === '' ? ' class="ici"' : '' ?>>Tous</a>
      <?php foreach (STATUTS_DON as $cle => $libelle): ?>
        <a href="dons.php?statut=<?= $cle ?>"<?= $filtre === $cle ? ' class="ici"' : '' ?>><?= $libelle ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (!$dons): ?>
      <p class="vide">Aucun soutien<?= $filtre ? ' avec ce statut' : '' ?> pour l'instant.</p>
    <?php else: ?>
      <div class="tableau">
        <table>
          <thead><tr><th>N°</th><th>Date</th><th>Joueur</th><th>Pack</th><th>Gems</th><th>Statut</th><th>Actions</th></tr></thead>
          <tbody>
          <?php foreach ($dons as $d): ?>
            <tr>
              <td><?= (int) $d['id'] ?></td>
              <td><?= e(date_fr($d['cree_le'])) ?></td>
              <td><?= e($d['pseudo']) ?></td>
              <td><?= e($d['pack_nom']) ?> <span class="text-muted">(<?= prix((int) $d['montant']) ?>)</span><?= $d['note'] ? '<br><small class="text-muted">' . e($d['note']) . '</small>' : '' ?></td>
              <td><?= (int) $d['gems'] ?></td>
              <td><span class="statut statut--<?= e($d['statut']) ?>"><?= e(STATUTS_DON[$d['statut']] ?? $d['statut']) ?></span></td>
              <td class="actions">
                <?php if (isset($suivant[$d['statut']])): [$nouveau, $texte] = $suivant[$d['statut']]; ?>
                  <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="statut"><input type="hidden" name="filtre" value="<?= e($filtre) ?>"><input type="hidden" name="id" value="<?= (int) $d['id'] ?>"><input type="hidden" name="statut" value="<?= $nouveau ?>"><button type="submit" class="btn btn-petit"><?= $texte ?></button></form>
                <?php endif; ?>
                <?php if (in_array($d['statut'], ['en_attente', 'paye'], true)): ?>
                  <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="statut"><input type="hidden" name="filtre" value="<?= e($filtre) ?>"><input type="hidden" name="id" value="<?= (int) $d['id'] ?>"><input type="hidden" name="statut" value="annule"><button type="submit" class="lien-bouton">Annuler</button></form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <h2>Enregistrer un soutien à la main</h2>
    <p>Pour un soutien réglé directement avec le staff (ticket Discord). Il est enregistré comme « Payé » ; passe-le en « Gems données » une fois les gems remises en jeu.</p>
    <form method="post" class="formulaire formulaire-ligne">
      <?= csrf_champ() ?>
      <input type="hidden" name="action" value="ajouter">
      <input type="hidden" name="filtre" value="<?= e($filtre) ?>">
      <label class="champ"><span>Pseudo</span><input type="text" name="pseudo" required></label>
      <label class="champ"><span>Pack</span>
        <select name="pack" required>
          <?php foreach (PACKS as $id => $p): ?><option value="<?= $id ?>"><?= e($p['nom']) ?> (<?= prix($p['prix']) ?>)</option><?php endforeach; ?>
        </select>
      </label>
      <label class="champ"><span>Note (facultatif)</span><input type="text" name="note" maxlength="200" placeholder="ex. ticket #42"></label>
      <button type="submit" class="btn">Enregistrer</button>
    </form>
  </article>
</main>
<?php require __DIR__ . '/../inc/bas.php'; ?>
