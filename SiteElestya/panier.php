<?php
/* Panier : les paiements en ligne sont en pause.
   Valider le panier enregistre une demande de soutien « en attente », que le staff traite à la main. */
require_once __DIR__ . '/inc/auth.php';

$_SESSION['panier'] = $_SESSION['panier'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    $action = $_POST['action'] ?? '';
    $pack   = (int) ($_POST['pack'] ?? 0);

    if ($action === 'ajouter' && isset(PACKS[$pack])) {
        $_SESSION['panier'][$pack] = min(10, ($_SESSION['panier'][$pack] ?? 0) + 1);
        flash('ok', PACKS[$pack]['nom'] . ' est dans ton panier.');
    } elseif ($action === 'retirer') {
        unset($_SESSION['panier'][$pack]);
    } elseif ($action === 'vider') {
        $_SESSION['panier'] = [];
    } elseif ($action === 'valider') {
        $u = exiger_connexion();
        if ($_SESSION['panier']) {
            $ins = db()->prepare('INSERT INTO dons (utilisateur_id, pack_id, pack_nom, montant, gems) VALUES (?, ?, ?, ?, ?)');
            foreach ($_SESSION['panier'] as $id => $qte) {
                if (!isset(PACKS[$id])) {
                    continue;
                }
                for ($i = 0; $i < $qte; $i++) {
                    $ins->execute([$u['id'], $id, PACKS[$id]['nom'], PACKS[$id]['prix'], PACKS[$id]['gems']]);
                }
            }
            $_SESSION['panier'] = [];
            notifier($u['id'], 'Ta demande de soutien est enregistrée. Ouvre un ticket sur le Discord et ping @grandperehiver pour la finaliser.', 'paiements.php');
            notifier_admins('Nouvelle demande de soutien de ' . $u['pseudo'] . '.', 'admin/dons.php');
            flash('ok', 'Demande enregistrée. Ouvre un ticket sur le Discord pour la finaliser.');
            rediriger('paiements.php');
        }
    }
    rediriger('panier.php');
}

$lignes = [];
$total  = 0;
foreach ($_SESSION['panier'] as $id => $qte) {
    if (isset(PACKS[$id])) {
        $lignes[$id] = $qte;
        $total += PACKS[$id]['prix'] * $qte;
    }
}

$titre = 'Panier';
$actif = 'panier';
require __DIR__ . '/inc/haut.php';
hero('Panier');
?>
<main class="cadre page-simple">
  <article class="wiki-article enneige">
    <div class="alert alert-attention"><p>⚠️<strong> Nos moyens de paiement rencontrent actuellement des problèmes.</strong> Si vous souhaitez soutenir le serveur, <strong>ouvrez un ticket</strong> et <strong>pingez @grandperehiver</strong>.</p></div>

    <?php if (!$lignes): ?>
      <p class="vide">Ton panier est vide. <a href="soutenir-serveur.php">Voir les packs</a></p>
    <?php else: ?>
      <div class="tableau">
        <table>
          <thead><tr><th>Pack</th><th>Quantité</th><th>Prix</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($lignes as $id => $qte): ?>
            <tr>
              <td><?= e(PACKS[$id]['nom']) ?></td>
              <td><?= (int) $qte ?></td>
              <td><?= prix(PACKS[$id]['prix'] * $qte) ?></td>
              <td>
                <form method="post">
                  <?= csrf_champ() ?>
                  <input type="hidden" name="action" value="retirer">
                  <input type="hidden" name="pack" value="<?= (int) $id ?>">
                  <button type="submit" class="lien-bouton">Retirer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
          <tfoot><tr><th>Total</th><td></td><td><strong><?= prix($total) ?></strong></td><td></td></tr></tfoot>
        </table>
      </div>

      <div class="barre-actions">
        <form method="post">
          <?= csrf_champ() ?>
          <input type="hidden" name="action" value="vider">
          <button type="submit" class="btn btn-discret">Vider le panier</button>
        </form>
        <form method="post">
          <?= csrf_champ() ?>
          <input type="hidden" name="action" value="valider">
          <button type="submit" class="btn"><?= $u ? 'Envoyer ma demande de soutien' : 'Se connecter pour continuer' ?></button>
        </form>
      </div>
      <p class="text-muted"><small>Aucun paiement n'est prélevé ici. Ta demande est enregistrée, puis le staff la finalise avec toi sur le Discord. En soutenant le serveur, tu acceptes nos&nbsp;<a href="conditions.php">conditions</a>.</small></p>
    <?php endif; ?>
  </article>
</main>
<?php require __DIR__ . '/inc/bas.php'; ?>
