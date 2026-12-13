<?php
require_once __DIR__ . '/../inc/auth.php';
exiger_admin();

$db = db();
$nbJoueurs   = (int) $db->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();
$nbNouveaux  = (int) $db->query("SELECT COUNT(*) FROM utilisateurs WHERE cree_le >= datetime('now', 'localtime', '-7 days')")->fetchColumn();
$nbAttente   = (int) $db->query("SELECT COUNT(*) FROM dons WHERE statut = 'en_attente'")->fetchColumn();
$gemsADonner = (int) $db->query("SELECT COALESCE(SUM(gems), 0) FROM dons WHERE statut = 'paye'")->fetchColumn();
$totalRecu   = (int) $db->query("SELECT COALESCE(SUM(montant), 0) FROM dons WHERE statut IN ('paye', 'gems_donnees')")->fetchColumn();
$derniers    = $db->query('SELECT pseudo, cree_le FROM utilisateurs ORDER BY id DESC LIMIT 5')->fetchAll();

$racine = '../';
$titre = 'Panel administrateur';
$actif = 'admin';
require __DIR__ . '/../inc/haut.php';
hero('Panel administrateur');
$page_admin = 'accueil';
?>
<main class="cadre wiki page-admin">
  <?php require __DIR__ . '/../inc/admin_menu.php'; ?>

  <article class="wiki-article enneige">
    <div class="chiffres">
      <div><strong><?= $nbJoueurs ?></strong><span>comptes inscrits</span></div>
      <div><strong><?= $nbNouveaux ?></strong><span>nouveaux cette semaine</span></div>
      <div><a href="dons.php?statut=en_attente"><strong><?= $nbAttente ?></strong><span>soutiens en attente</span></a></div>
      <div><a href="dons.php?statut=paye"><strong><?= $gemsADonner ?></strong><span>gems à donner en jeu</span></a></div>
      <div><strong><?= prix($totalRecu) ?></strong><span>reçus au total</span></div>
    </div>

    <h2>Derniers inscrits</h2>
    <?php if (!$derniers): ?>
      <p class="vide">Personne ne s'est encore inscrit.</p>
    <?php else: ?>
      <div class="tableau">
        <table>
          <tbody>
          <?php foreach ($derniers as $j): ?>
            <tr><td><?= e($j['pseudo']) ?></td><td><?= e(date_fr($j['cree_le'])) ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/../inc/bas.php'; ?>
