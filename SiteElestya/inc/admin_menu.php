<?php
/* Menu latéral du panel administrateur. $page_admin = 'accueil' | 'utilisateurs' | 'dons' | 'notifications' */
$entrees = [
    'accueil'       => ['index.php', 'Tableau de bord'],
    'utilisateurs'  => ['utilisateurs.php', 'Utilisateurs'],
    'dons'          => ['dons.php', 'Soutiens'],
    'notifications' => ['notifications.php', 'Envoyer une notification'],
];
?>
<aside class="sommaire enneige" aria-label="Panel administrateur">
  <p class="sommaire-titre">Administration</p>
  <ul>
    <?php foreach ($entrees as $cle => [$fichier, $texte]): ?>
      <li><a href="<?= $fichier ?>"<?= ($page_admin ?? '') === $cle ? ' class="ici" aria-current="page"' : '' ?>><?= $texte ?></a></li>
    <?php endforeach; ?>
  </ul>
</aside>
