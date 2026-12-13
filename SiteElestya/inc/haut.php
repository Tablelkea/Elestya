<?php
/* En-tête commun à toutes les pages.
   Variables possibles avant l'include :
   $titre (titre de l'onglet), $description, $actif (wiki, bedrock, voter, soutenir, serveur), $racine ('' ou '../') */

require_once __DIR__ . '/auth.php';

$racine      = $racine ?? '';
$actif       = $actif ?? '';
$description = $description ?? 'Serveur Minecraft survie communautaire en 1.21. Guildes, métiers, collections, arène PvP.';
$u           = utilisateur();
$nonLues     = nb_notifications_non_lues();

$lien = function (string $page, string $cle, string $texte) use ($racine, $actif): string {
    $estActif = $cle === $actif;
    return '<a href="' . $racine . $page . '"' . ($estActif ? ' class="actif" aria-current="page"' : '') . '>' . $texte . '</a>';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($titre) ? $titre . ' · Eléstya' : 'Eléstya') ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="icon" href="<?= $racine ?>assets/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Karla:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $racine ?>style.css">
</head>
<body class="chargement">

<canvas id="neige" aria-hidden="true"></canvas>

<!-- ============ Navigation ============ -->
<header class="nav">
  <div class="nav-in">
    <a class="marque" href="<?= $racine ?>index.php">
      <img src="<?= $racine ?>assets/logo-noel-transparent.png" alt="" width="34" height="34">
      Eléstya
    </a>
    <button class="menu-btn" aria-expanded="false" aria-controls="nav-menu">Menu</button>

    <div class="nav-menu" id="nav-menu">
      <ul class="nav-liens">
        <li>
          <details>
            <summary<?= $actif === 'serveur' ? ' class="actif"' : '' ?>>Le serveur</summary>
            <ul class="sous-menu">
              <li><a href="https://xn--elstya-cva.fr/mode-de-jeu">Mode de jeu</a></li>
              <li><a href="https://xn--elstya-cva.fr/mondes">Les mondes</a></li>
              <li><a href="https://xn--elstya-cva.fr/quetes">Quêtes &amp; objectif</a></li>
              <li><a href="https://xn--elstya-cva.fr/evenements">Les événements</a></li>
            </ul>
          </details>
        </li>
        <li><?= $lien('wiki.php', 'wiki', 'Wiki') ?></li>
        <li><?= $lien('bedrock.php', 'bedrock', 'Bedrock') ?></li>
        <li><?= $lien('voter.php', 'voter', 'Voter') ?></li>
        <li><?= $lien('soutenir.php', 'soutenir', 'Soutenir') ?></li>
      </ul>

      <ul class="nav-liens nav-compte">
<?php if ($u): ?>
        <li>
          <a href="<?= $racine ?>notifications.php" class="cloche<?= $actif === 'notifications' ? ' actif' : '' ?>" aria-label="Notifications<?= $nonLues ? ' (' . $nonLues . ' non lues)' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <?php if ($nonLues): ?><span class="pastille-notif"><?= $nonLues > 9 ? '9+' : $nonLues ?></span><?php endif; ?>
          </a>
        </li>
        <li>
          <details class="menu-compte">
            <summary<?= in_array($actif, ['profil', 'paiements', 'panier', 'admin'], true) ? ' class="actif"' : '' ?>>
              <img class="avatar-mini" src="https://mc-heads.net/avatar/<?= e(ltrim($u['pseudo'], '.')) ?>/48.png" alt="" width="22" height="22">
              <?= e($u['pseudo']) ?>
            </summary>
            <ul class="sous-menu sous-menu--droite">
              <li><a href="<?= $racine ?>profil.php">Profil</a></li>
              <li><a href="<?= $racine ?>paiements.php">Vos paiements</a></li>
              <li><a href="<?= $racine ?>panier.php">Panier</a></li>
              <?php if ($u['role'] === 'admin'): ?>
              <li><a href="<?= $racine ?>admin/index.php">Panel administrateur</a></li>
              <?php endif; ?>
              <li>
                <form method="post" action="<?= $racine ?>deconnexion.php">
                  <?= csrf_champ() ?>
                  <button type="submit" class="lien-bouton">Déconnexion</button>
                </form>
              </li>
            </ul>
          </details>
        </li>
<?php else: ?>
        <li><?= $lien('connexion.php', 'connexion', 'Connexion') ?></li>
        <li><?= $lien('inscription.php', 'inscription', 'Inscription') ?></li>
<?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="guirlande" aria-hidden="true"><svg id="guirlande"></svg></div>
</header>
<?php $messages = afficher_flash(); if ($messages): ?>
<div class="toasts"><?= $messages ?></div>
<?php endif; ?>
<?php
/* Bannière standard des pages : hero('Titre', 'Sous-titre') */
function hero(string $titre, ?string $sous = null): void
{
    $long = mb_strlen($titre) > 12 ? ' h1-nom--long' : '';
    echo '<section class="hero hero--page">' . "\n"
       . '  <div class="hero-in">' . "\n"
       . '    <h1><span class="h1-nom' . $long . '" data-texte="' . e($titre) . '">' . e($titre) . '</span></h1>' . "\n"
       . ($sous ? '    <p class="hero-pitch">' . e($sous) . '</p>' . "\n" : '')
       . '  </div>' . "\n"
       . '  ' . file_get_contents(__DIR__ . '/_sol.html') . "\n"
       . '</section>' . "\n";
}
