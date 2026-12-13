<?php
$titre = 'Bedrock';
$description = 'Rejoindre Éléstya depuis Minecraft Bedrock, sur téléphone, tablette, PC et console.';
$actif = 'bedrock';
require __DIR__ . '/inc/haut.php';
?>
<!-- ============ En-tête ============ -->
<section class="hero hero--page">
  <div class="hero-in">
    <h1><span class="h1-nom" data-texte="Bedrock">Bedrock</span></h1>
    <p class="hero-pitch">Rejoindre Éléstya depuis Minecraft Bedrock, sur téléphone, tablette, PC et console.</p>
  </div>
  <div class="sol-neige" aria-hidden="true">
    <svg viewBox="0 0 1440 150" preserveAspectRatio="xMidYMax slice">
      <path d="M40 33 L54 76 L26 76 Z" fill="#0D1229"/><path d="M40 33 L44 42 L36 42 Z" fill="#F4F8FF"/><path d="M40 60 L60 97 L20 97 Z" fill="#0D1229"/><path d="M40 60 L46 69 L34 69 Z" fill="#F4F8FF"/><path d="M40 86 L66 120 L14 120 Z" fill="#0D1229"/><path d="M40 86 L47 96 L33 96 Z" fill="#F4F8FF"/><rect x="37" y="120" width="6" height="10" fill="#0D1229"/><path d="M105 58 L116 90 L94 90 Z" fill="#0D1229"/><path d="M105 58 L108 65 L102 65 Z" fill="#F4F8FF"/><path d="M105 78 L120 105 L90 105 Z" fill="#0D1229"/><path d="M105 78 L109 85 L101 85 Z" fill="#F4F8FF"/><path d="M105 97 L124 122 L86 122 Z" fill="#0D1229"/><path d="M105 97 L110 104 L100 104 Z" fill="#F4F8FF"/><rect x="102" y="122" width="6" height="7" fill="#0D1229"/><path d="M165 18 L182 68 L148 68 Z" fill="#0D1229"/><path d="M165 18 L170 29 L160 29 Z" fill="#F4F8FF"/><path d="M165 49 L188 92 L142 92 Z" fill="#0D1229"/><path d="M165 49 L172 60 L158 60 Z" fill="#F4F8FF"/><path d="M165 80 L195 119 L135 119 Z" fill="#0D1229"/><path d="M165 80 L173 91 L157 91 Z" fill="#F4F8FF"/><rect x="162" y="119" width="6" height="11" fill="#0D1229"/><path d="M230 68 L239 95 L221 95 Z" fill="#0D1229"/><path d="M230 68 L233 74 L227 74 Z" fill="#F4F8FF"/><path d="M230 85 L243 108 L217 108 Z" fill="#0D1229"/><path d="M230 85 L234 91 L226 91 Z" fill="#F4F8FF"/><path d="M230 102 L246 123 L214 123 Z" fill="#0D1229"/><path d="M230 102 L235 108 L225 108 Z" fill="#F4F8FF"/><rect x="227" y="123" width="6" height="6" fill="#0D1229"/><path d="M1210 63 L1220 92 L1200 92 Z" fill="#0D1229"/><path d="M1210 63 L1213 70 L1207 70 Z" fill="#F4F8FF"/><path d="M1210 81 L1224 107 L1196 107 Z" fill="#0D1229"/><path d="M1210 81 L1214 88 L1206 88 Z" fill="#F4F8FF"/><path d="M1210 99 L1228 123 L1192 123 Z" fill="#0D1229"/><path d="M1210 99 L1215 106 L1205 106 Z" fill="#F4F8FF"/><rect x="1207" y="123" width="6" height="6" fill="#0D1229"/><path d="M1270 23 L1286 70 L1254 70 Z" fill="#0D1229"/><path d="M1270 23 L1274 34 L1266 34 Z" fill="#F4F8FF"/><path d="M1270 52 L1292 93 L1248 93 Z" fill="#0D1229"/><path d="M1270 52 L1276 63 L1264 63 Z" fill="#F4F8FF"/><path d="M1270 82 L1299 120 L1241 120 Z" fill="#0D1229"/><path d="M1270 82 L1278 92 L1262 92 Z" fill="#F4F8FF"/><rect x="1267" y="120" width="6" height="10" fill="#0D1229"/><path d="M1335 53 L1346 87 L1324 87 Z" fill="#0D1229"/><path d="M1335 53 L1338 60 L1332 60 Z" fill="#F4F8FF"/><path d="M1335 74 L1351 103 L1319 103 Z" fill="#0D1229"/><path d="M1335 74 L1339 82 L1331 82 Z" fill="#F4F8FF"/><path d="M1335 95 L1355 122 L1315 122 Z" fill="#0D1229"/><path d="M1335 95 L1341 102 L1329 102 Z" fill="#F4F8FF"/><rect x="1332" y="122" width="6" height="8" fill="#0D1229"/><path d="M1400 33 L1414 76 L1386 76 Z" fill="#0D1229"/><path d="M1400 33 L1404 42 L1396 42 Z" fill="#F4F8FF"/><path d="M1400 60 L1420 97 L1380 97 Z" fill="#0D1229"/><path d="M1400 60 L1406 69 L1394 69 Z" fill="#F4F8FF"/><path d="M1400 86 L1426 120 L1374 120 Z" fill="#0D1229"/><path d="M1400 86 L1407 96 L1393 96 Z" fill="#F4F8FF"/><rect x="1397" y="120" width="6" height="10" fill="#0D1229"/><path d="M300 83 L307 103 L293 103 Z" fill="#141B3A"/><path d="M300 83 L302 88 L298 88 Z" fill="#F4F8FF"/><path d="M300 96 L310 113 L290 113 Z" fill="#141B3A"/><path d="M300 96 L303 100 L297 100 Z" fill="#F4F8FF"/><path d="M300 108 L312 124 L288 124 Z" fill="#141B3A"/><path d="M300 108 L303 113 L297 113 Z" fill="#F4F8FF"/><rect x="297" y="124" width="6" height="4" fill="#141B3A"/><path d="M1150 80 L1157 102 L1143 102 Z" fill="#141B3A"/><path d="M1150 80 L1152 85 L1148 85 Z" fill="#F4F8FF"/><path d="M1150 93 L1160 112 L1140 112 Z" fill="#141B3A"/><path d="M1150 93 L1153 98 L1147 98 Z" fill="#F4F8FF"/><path d="M1150 107 L1163 124 L1137 124 Z" fill="#141B3A"/><path d="M1150 107 L1154 112 L1146 112 Z" fill="#F4F8FF"/><rect x="1147" y="124" width="6" height="5" fill="#141B3A"/>
      <path fill="#E6EEFC" d="M0 118 C160 98 300 128 460 112 C640 94 780 126 960 110 C1120 96 1280 122 1440 104 V150 H0 Z"/>
      <path fill="#121830" d="M0 136 C200 120 360 144 560 132 C760 118 900 142 1100 130 C1240 122 1360 134 1440 128 V150 H0 Z"/>
    </svg>
  </div>
</section>

<main class="cadre page-simple">
  <article class="wiki-article enneige">
<p class="lead">Éléstya se joue aussi depuis Minecraft Bedrock, sur téléphone,
tablette, PC Windows et console. Tu retrouves les mêmes joueurs, les mêmes
mondes et la même progression que sur Java.</p>
<h2>Sur téléphone, tablette et PC Windows</h2>
<p>Ajoute le serveur directement dans ta liste, avec ces informations.</p>
<div class="tableau">
<table>
<tbody>
<tr><th scope="row">Nom du serveur</th><td><code>Eléstya</code></td></tr>
<tr><th scope="row">Adresse</th><td><code>91.197.6.201</code></td></tr>
<tr><th scope="row">Port</th><td><code>47209</code></td></tr>
</tbody>
</table>
</div>
<p class="text-muted">Attention au port. Bedrock n'utilise pas le même
que les joueurs Java, il faut bien saisir <code>47209</code>.</p>
<h2>Sur Switch, PS4, PS5 et Xbox</h2>
<p>Les consoles n'autorisent pas l'ajout d'un serveur personnalisé. Il faut
passer par un intermédiaire, qui te propose un menu pour saisir l'adresse.</p>
<ol>
<li>Ajoute <strong>BedrockTGT</strong> ou <strong>BedrockTGTBot</strong> en ami
sur Minecraft Bedrock.</li>
<li>Rejoins ensuite la partie de <strong>BedrockTGT</strong> ou
<strong>BedrockTGTBot</strong>.</li>
<li>Un menu s'ouvre. Renseigne les informations ci-dessous.</li>
</ol>
<div class="tableau">
<table>
<tbody>
<tr><th scope="row">Nom du serveur</th><td><code>Eléstya</code></td></tr>
<tr><th scope="row">Adresse</th><td><code>91.197.6.201</code></td></tr>
<tr><th scope="row">Port</th><td><code>47209</code></td></tr>
</tbody>
</table>
</div>
<h2>Si la connexion ne passe pas</h2>
<p>Il reste une seconde méthode, en changeant les DNS de ta console. Ça se fait
dans les réglages réseau de la console, pas dans Minecraft.</p>
<div class="tableau">
<table>
<tbody>
<tr><th scope="row">DNS primaire</th><td><code>104.238.130.180</code></td></tr>
<tr><th scope="row">DNS secondaire</th><td><code>008.008.008.008</code></td></tr>
</tbody>
</table>
</div>
<p class="text-muted">Le second se lit bien <code>8.8.8.8</code>. Les
consoles imposent trois chiffres par case, d'où les zéros devant.</p>
<p>Une fois les DNS changés, reviens dans Minecraft Bedrock.</p>
<ol>
<li>Connecte-toi à n'importe quel serveur de la liste proposée.</li>
<li>Un menu s'ouvre, avec la possibilité d'entrer une adresse.</li>
<li>Saisis l'adresse <code>91.197.6.201</code> et le port <code>47209</code>.</li>
</ol>
<h2>Ton pseudo en jeu</h2>
<p>En arrivant sur le serveur, tu remarqueras un <strong>point devant ton
pseudo</strong>. C'est normal, et c'est voulu. Ça évite qu'un joueur Bedrock et
un joueur Java portant le même nom soient confondus.</p>
<p>Ça ne change rien pour toi, à une exception près. Sur les
<a href="voter.php">sites de vote</a>, saisis ton pseudo <strong>sans le
point</strong>, tel que tu le connais. Les récompenses arriveront bien.</p>
<div class="alert alert-attention" role="alert">
<strong>Quelques différences d'affichage.</strong> Les décors et les menus
personnalisés du serveur reposent sur un pack de ressources que Bedrock ne
sait pas lire. Tu verras donc des menus plus sobres et certains objets sous
leur apparence d'origine. Tout fonctionne pareil, seule l'apparence change.
</div>
  </article>
</main>

<?php require __DIR__ . '/inc/bas.php'; ?>
