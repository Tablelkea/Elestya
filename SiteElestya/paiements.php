<?php
require_once __DIR__ . '/inc/auth.php';
$u = exiger_connexion();

$st = db()->prepare('SELECT * FROM dons WHERE utilisateur_id = ? ORDER BY id DESC');
$st->execute([$u['id']]);
$dons = $st->fetchAll();

$titre = 'Vos paiements';
$actif = 'paiements';
require __DIR__ . '/inc/haut.php';
hero('Vos paiements');
?>
<main class="cadre page-simple">
  <article class="wiki-article enneige">
    <?php if (!$dons): ?>
      <p class="vide">Tu n'as encore envoyé aucun soutien. <a href="soutenir-serveur.php">Voir les packs</a></p>
    <?php else: ?>
      <div class="tableau">
        <table>
          <thead><tr><th>Date</th><th>Pack</th><th>Montant</th><th>Statut</th></tr></thead>
          <tbody>
          <?php foreach ($dons as $d): ?>
            <tr>
              <td><?= e(date_fr($d['cree_le'])) ?></td>
              <td><?= e($d['pack_nom']) ?></td>
              <td><?= prix((int) $d['montant']) ?></td>
              <td><span class="statut statut--<?= e($d['statut']) ?>"><?= e(STATUTS_DON[$d['statut']] ?? $d['statut']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="text-muted"><small>« En attente » : ta demande est enregistrée, le staff la traite avec toi sur le Discord. « Gems données » : tout est réglé, tes gems sont en jeu.</small></p>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
