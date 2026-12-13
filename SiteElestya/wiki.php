<?php
$titre = 'Wiki';
$description = 'Toutes les commandes d\'Éléstya, rubrique par rubrique.';
$actif = 'wiki';
require __DIR__ . '/inc/haut.php';
?>
<!-- ============ En-tête du wiki ============ -->
<section class="hero hero--page">
  <div class="hero-in">
    <h1><span class="h1-nom" data-texte="Wiki">Wiki</span></h1>
    <p class="hero-pitch">Toutes les commandes d'Éléstya, rubrique par rubrique.</p>
  </div>
  <div class="sol-neige" aria-hidden="true">
    <svg viewBox="0 0 1440 150" preserveAspectRatio="xMidYMax slice">
      <path d="M40 33 L54 76 L26 76 Z" fill="#0D1229"/><path d="M40 33 L44 42 L36 42 Z" fill="#F4F8FF"/><path d="M40 60 L60 97 L20 97 Z" fill="#0D1229"/><path d="M40 60 L46 69 L34 69 Z" fill="#F4F8FF"/><path d="M40 86 L66 120 L14 120 Z" fill="#0D1229"/><path d="M40 86 L47 96 L33 96 Z" fill="#F4F8FF"/><rect x="37" y="120" width="6" height="10" fill="#0D1229"/><path d="M105 58 L116 90 L94 90 Z" fill="#0D1229"/><path d="M105 58 L108 65 L102 65 Z" fill="#F4F8FF"/><path d="M105 78 L120 105 L90 105 Z" fill="#0D1229"/><path d="M105 78 L109 85 L101 85 Z" fill="#F4F8FF"/><path d="M105 97 L124 122 L86 122 Z" fill="#0D1229"/><path d="M105 97 L110 104 L100 104 Z" fill="#F4F8FF"/><rect x="102" y="122" width="6" height="7" fill="#0D1229"/><path d="M165 18 L182 68 L148 68 Z" fill="#0D1229"/><path d="M165 18 L170 29 L160 29 Z" fill="#F4F8FF"/><path d="M165 49 L188 92 L142 92 Z" fill="#0D1229"/><path d="M165 49 L172 60 L158 60 Z" fill="#F4F8FF"/><path d="M165 80 L195 119 L135 119 Z" fill="#0D1229"/><path d="M165 80 L173 91 L157 91 Z" fill="#F4F8FF"/><rect x="162" y="119" width="6" height="11" fill="#0D1229"/><path d="M230 68 L239 95 L221 95 Z" fill="#0D1229"/><path d="M230 68 L233 74 L227 74 Z" fill="#F4F8FF"/><path d="M230 85 L243 108 L217 108 Z" fill="#0D1229"/><path d="M230 85 L234 91 L226 91 Z" fill="#F4F8FF"/><path d="M230 102 L246 123 L214 123 Z" fill="#0D1229"/><path d="M230 102 L235 108 L225 108 Z" fill="#F4F8FF"/><rect x="227" y="123" width="6" height="6" fill="#0D1229"/><path d="M1210 63 L1220 92 L1200 92 Z" fill="#0D1229"/><path d="M1210 63 L1213 70 L1207 70 Z" fill="#F4F8FF"/><path d="M1210 81 L1224 107 L1196 107 Z" fill="#0D1229"/><path d="M1210 81 L1214 88 L1206 88 Z" fill="#F4F8FF"/><path d="M1210 99 L1228 123 L1192 123 Z" fill="#0D1229"/><path d="M1210 99 L1215 106 L1205 106 Z" fill="#F4F8FF"/><rect x="1207" y="123" width="6" height="6" fill="#0D1229"/><path d="M1270 23 L1286 70 L1254 70 Z" fill="#0D1229"/><path d="M1270 23 L1274 34 L1266 34 Z" fill="#F4F8FF"/><path d="M1270 52 L1292 93 L1248 93 Z" fill="#0D1229"/><path d="M1270 52 L1276 63 L1264 63 Z" fill="#F4F8FF"/><path d="M1270 82 L1299 120 L1241 120 Z" fill="#0D1229"/><path d="M1270 82 L1278 92 L1262 92 Z" fill="#F4F8FF"/><rect x="1267" y="120" width="6" height="10" fill="#0D1229"/><path d="M1335 53 L1346 87 L1324 87 Z" fill="#0D1229"/><path d="M1335 53 L1338 60 L1332 60 Z" fill="#F4F8FF"/><path d="M1335 74 L1351 103 L1319 103 Z" fill="#0D1229"/><path d="M1335 74 L1339 82 L1331 82 Z" fill="#F4F8FF"/><path d="M1335 95 L1355 122 L1315 122 Z" fill="#0D1229"/><path d="M1335 95 L1341 102 L1329 102 Z" fill="#F4F8FF"/><rect x="1332" y="122" width="6" height="8" fill="#0D1229"/><path d="M1400 33 L1414 76 L1386 76 Z" fill="#0D1229"/><path d="M1400 33 L1404 42 L1396 42 Z" fill="#F4F8FF"/><path d="M1400 60 L1420 97 L1380 97 Z" fill="#0D1229"/><path d="M1400 60 L1406 69 L1394 69 Z" fill="#F4F8FF"/><path d="M1400 86 L1426 120 L1374 120 Z" fill="#0D1229"/><path d="M1400 86 L1407 96 L1393 96 Z" fill="#F4F8FF"/><rect x="1397" y="120" width="6" height="10" fill="#0D1229"/><path d="M300 83 L307 103 L293 103 Z" fill="#141B3A"/><path d="M300 83 L302 88 L298 88 Z" fill="#F4F8FF"/><path d="M300 96 L310 113 L290 113 Z" fill="#141B3A"/><path d="M300 96 L303 100 L297 100 Z" fill="#F4F8FF"/><path d="M300 108 L312 124 L288 124 Z" fill="#141B3A"/><path d="M300 108 L303 113 L297 113 Z" fill="#F4F8FF"/><rect x="297" y="124" width="6" height="4" fill="#141B3A"/><path d="M1150 80 L1157 102 L1143 102 Z" fill="#141B3A"/><path d="M1150 80 L1152 85 L1148 85 Z" fill="#F4F8FF"/><path d="M1150 93 L1160 112 L1140 112 Z" fill="#141B3A"/><path d="M1150 93 L1153 98 L1147 98 Z" fill="#F4F8FF"/><path d="M1150 107 L1163 124 L1137 124 Z" fill="#141B3A"/><path d="M1150 107 L1154 112 L1146 112 Z" fill="#F4F8FF"/><rect x="1147" y="124" width="6" height="5" fill="#141B3A"/>
      <path fill="#E6EEFC" d="M0 118 C160 98 300 128 460 112 C640 94 780 126 960 110 C1120 96 1280 122 1440 104 V150 H0 Z"/>
      <path fill="#121830" d="M0 136 C200 120 360 144 560 132 C760 118 900 142 1100 130 C1240 122 1360 134 1440 128 V150 H0 Z"/>
    </svg>
  </div>
</section>

<main class="cadre wiki">
  <aside class="sommaire enneige" aria-label="Sommaire">
    <p class="sommaire-titre">Sommaire</p>
    <ul>
        <li><a href="#ton-objectif">Ton objectif</a></li>
        <li><a href="#proteger-son-terrain-les-guildes">Protéger son terrain : les guildes</a></li>
        <li><a href="#gagner-de-l-argent">Gagner de l'argent</a></li>
        <li><a href="#progresser">Progresser</a></li>
        <li><a href="#les-caisses-et-l-equipement-qu-on-y-trouve">Les caisses, et l'équipement qu'on y trouve</a></li>
        <li><a href="#le-nether">Le Nether</a></li>
        <li><a href="#se-deplacer">Se déplacer</a></li>
        <li><a href="#parler-et-se-faire-aider">Parler, et se faire aider</a></li>
        <li><a href="#les-grades">Les grades</a></li>
        <li><a href="#le-grade-premium">Le grade Premium</a></li>
    </ul>
  </aside>

  <article class="wiki-article">
<p class="lead">Tout ce qu'il faut savoir pour jouer sur Éléstya. Cette page s'ouvre aussi en jeu avec&nbsp;<code>/wiki</code>.</p>
<hr>
<h2 id="ton-objectif">Ton objectif</h2>
<p>Installe-toi dans le monde&nbsp;<strong>Survie</strong>, fonde ta guilde, protège ton terrain, puis fais tourner ton économie : mine, cultive, construis des fermes, et revends ce que tu produis.</p>
<p>Rien d'important ne s'achète. Les collections, les métiers et les niveaux se gagnent en jouant, et personne ne peut les obtenir à ta place.</p>
<h3>Tes cinq premières minutes</h3>
<ol>
<li><code>/rtp</code>&nbsp;— atterris quelque part au hasard dans la Survie.</li>
<li>Trouve un coin qui te plaît, puis&nbsp;<code>/sethome</code>&nbsp;pour pouvoir y revenir.</li>
<li>Mine et récolte de quoi te lancer. Le&nbsp;<strong>Monde Ressources</strong>&nbsp;est fait pour ça : creuse-le sans scrupule, il est remis à neuf régulièrement. Tu y vas avec&nbsp;<code>/monde</code>.</li>
<li><code>/vendre</code>&nbsp;pour transformer tes premières récoltes en pièces.</li>
<li>Avec 100 pièces,&nbsp;<code>/guilde create</code>&nbsp;puis&nbsp;<code>/guilde claim</code>&nbsp;: ton terrain est protégé.</li>
</ol>
<hr>
<h2 id="proteger-son-terrain-les-guildes">Protéger son terrain : les guildes</h2>
<p>Sans guilde, rien ne t'appartient. C'est la première chose à faire une fois ton coin trouvé.</p>
<p>Place-toi dans le chunk à protéger et tape&nbsp;<code>/guilde claim</code>. L'argent vient de la banque de ta guilde, et il n'y a&nbsp;<strong>aucune limite de nombre</strong>&nbsp;— c'est le prix qui monte.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Tes 5 premiers chunks</strong></td>
<td><strong>gratuits</strong></td>
</tr>
<tr>
<td>Du 6<sup>e</sup>&nbsp;au 100<sup>e</sup></td>
<td>1 000 pièces</td>
</tr>
<tr>
<td>Du 101<sup>e</sup>&nbsp;au 200<sup>e</sup></td>
<td>10 000 pièces</td>
</tr>
<tr>
<td>Du 201<sup>e</sup>&nbsp;au 300<sup>e</sup></td>
<td>20 000 pièces</td>
</tr>
<tr>
<td>Ensuite</td>
<td>+10 000 par tranche de cent</td>
</tr>
</tbody>
</table></div>
<p class="text-muted"><small>Une jeune guilde peut donc se poser sans avoir rien farmé. S'étendre très loin, en revanche, se paie.</small></p>
<h3>Monter et gérer sa guilde</h3>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/guilde create (nom)</code></td>
<td>Créer ta guilde.</td>
</tr>
<tr>
<td><code>/guilde rename (nom)</code></td>
<td>Renommer ta guilde. Chef uniquement,&nbsp;<strong>10&nbsp;000 pièces</strong>. Les claims, le coffre et le warp restent en place.</td>
</tr>
<tr>
<td><code>/guilde invite (pseudo)</code></td>
<td>Inviter un joueur.</td>
</tr>
<tr>
<td><code>/guilde accept</code>&nbsp;·&nbsp;<code>/guilde deny</code></td>
<td>Accepter ou refuser une invitation.</td>
</tr>
<tr>
<td><code>/guilde promote</code>&nbsp;·&nbsp;<code>/guilde demote</code></td>
<td>Changer le rang d'un membre.</td>
</tr>
<tr>
<td><code>/guilde kick (pseudo)</code></td>
<td>Expulser un membre.</td>
</tr>
<tr>
<td><code>/guilde leave</code></td>
<td>Quitter ta guilde. Le chef doit d'abord transmettre son rôle.</td>
</tr>
<tr>
<td><code>/guilde disband</code></td>
<td>Dissoudre la guilde. Chef uniquement, et irréversible.</td>
</tr>
<tr>
<td><code>/guilde amis</code></td>
<td>Ajouter des amis qui ne sont pas dans votre guilde à des chunks.</td>
</tr>
<tr>
<td><code>/guilde cadenas</code></td>
<td>Sécurisez vos coffres.</td>
</tr>
<tr>
<td><code>/guilde list</code>&nbsp;·&nbsp;<code>/guilde info (nom)</code></td>
<td>Voir les guildes du serveur.</td>
</tr>
</tbody>
</table></div>
<h3>Le territoire</h3>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/guilde claim</code></td>
<td>Revendiquer le chunk où tu te tiens.</td>
</tr>
<tr>
<td><code>/guilde claim (rayon)</code></td>
<td>Revendiquer plusieurs chunks d'un coup. Refusé si la banque est trop juste.</td>
</tr>
<tr>
<td><code>/guilde unclaim</code>&nbsp;·&nbsp;<code>/guilde unclaim (rayon)</code></td>
<td>Libérer du terrain.&nbsp;<strong>L'argent n'est pas remboursé.</strong></td>
</tr>
<tr>
<td><code>/guilde map</code></td>
<td>Voir les chunks autour de toi et à qui ils sont.</td>
</tr>
<tr>
<td><code>/guilde motd</code></td>
<td>Le message affiché à qui entre sur ton territoire.</td>
</tr>
</tbody>
</table></div>
<h3>Parler entre membres</h3>
<p><code>/guilde chat</code>&nbsp;bascule ton chat en privé avec ta guilde ; retape-le pour revenir au chat public. Plus rapide : commence ton message par&nbsp;<code>!</code>&nbsp;et il part directement aux membres.</p>
<h3>Le menu de guilde</h3>
<p><code>/guilde</code>&nbsp;ouvre le menu qui regroupe le reste :</p>
<ul>
<li><strong>La banque</strong>&nbsp;— les pièces déposées par les membres. C'est elle qui paie les claims : à sec, plus de claim possible.</li>
<li><strong>La réserve</strong>&nbsp;— le stockage des récompenses gagnées en événement.</li>
<li><strong>La boutique</strong>&nbsp;— des spawners et divers objets, payés avec les ressources de la guilde.</li>
<li><strong>Les permissions</strong>&nbsp;— le chef y règle ce que chaque rang a le droit de faire.</li>
</ul>
<h3>Les événements de guilde</h3>
<p><strong>Le Coffre de Guilde</strong>&nbsp;tourne tout le mois : déposez-y des blocs de minerai pour grimper au classement, les mieux placées récoltent les meilleures récompenses. Un classement interne montre qui, chez vous, a le plus contribué.</p>
<p><strong>L'objectif de la semaine</strong>&nbsp;rapporte jusqu'à 200 niveaux de guilde.</p>
<h3>Ouvrir sa base aux autres</h3>
<p>Un warp public permet aux autres joueurs de venir voir ta base ou ton commerce.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/setwarp (nom)</code></td>
<td>Créer le warp de ta guilde.</td>
</tr>
<tr>
<td><code>/delwarp</code></td>
<td>Le supprimer. Les J'aime accumulés partent avec.</td>
</tr>
<tr>
<td><code>/warp (nom)</code></td>
<td>Se rendre au warp d'une guilde, même sans en être membre.</td>
</tr>
<tr>
<td><code>/warp liste</code></td>
<td>Tous les warps du serveur.</td>
</tr>
</tbody>
</table></div>
<hr>
<h2 id="gagner-de-l-argent">Gagner de l'argent</h2>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/vendre</code></td>
<td>Revendre tes ressources contre des pièces.</td>
</tr>
<tr>
<td><code>/boutique</code></td>
<td>Acheter objets et ressources.</td>
</tr>
<tr>
<td><code>/hdv</code></td>
<td>L'Hôtel des Ventes : ce que les joueurs proposent.</td>
</tr>
<tr>
<td><code>/hdv sell (prix)</code></td>
<td>Mettre en vente l'objet que tu tiens.</td>
</tr>
<tr>
<td><code>/money</code>&nbsp;·&nbsp;<code>/balancetop</code></td>
<td>Ton solde, et le classement des plus riches.</td>
</tr>
<tr>
<td><code>/pay (pseudo)</code></td>
<td>Envoyer de l'argent.</td>
</tr>
<tr>
<td><code>/trade (pseudo)</code></td>
<td>Échanger en direct avec un joueur.</td>
</tr>
<tr>
<td><code>/boutiquegems</code></td>
<td>Dépenser tes gems.</td>
</tr>
</tbody>
</table></div>
<div class="alert alert-info"><strong>Le rachat doublé.</strong>&nbsp;Toutes les deux heures, une ressource tirée au hasard se revend&nbsp;<strong>au double</strong>&nbsp;pendant dix minutes. Une barre en haut de l'écran annonce laquelle et le temps restant. Garder un stock finit toujours par payer.</div>
<hr>
<h2 id="progresser">Progresser</h2>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/metier</code></td>
<td>Cinq métiers, cent niveaux chacun. Un coffre à chaque niveau, du premier au centième.</td>
</tr>
<tr>
<td><code>/competence</code></td>
<td>Activer ou couper tes compétences.</td>
</tr>
<tr>
<td><code>/collection</code></td>
<td>Cinquante-trois trouvailles à dénicher. Ni achat, ni échange.</td>
</tr>
<tr>
<td><code>/pass</code></td>
<td>Ta progression de saison.</td>
</tr>
<tr>
<td><code>/profil</code></td>
<td>Le profil d'un joueur.</td>
</tr>
</tbody>
</table></div>
<h3>Ton outil de métier</h3>
<p>Au&nbsp;<strong>niveau 31</strong>, ton métier te remet un instrument à toi : une&nbsp;<strong>pioche</strong>&nbsp;pour le Mineur, une&nbsp;<strong>hache</strong>&nbsp;pour le Bûcheron, une&nbsp;<strong>canne</strong>&nbsp;pour le Pêcheur, une&nbsp;<strong>houe</strong>&nbsp;pour le Fermier. Le Constructeur n'en a pas — il ne récolte rien, son travail passe par tous les blocs du jeu.</p>
<p>Il a&nbsp;<strong>ses propres cent niveaux</strong>, sans rapport avec ceux du métier : il gagne un point par bloc travaillé&nbsp;<em>avec lui</em>. Une pioche neuve dans les mains d'un Mineur niveau 80 commence quand même à zéro — l'outil raconte l'usage qu'on en fait, pas le passé du joueur.</p>
<p>Il change à&nbsp;<strong>huit paliers</strong>. Entre deux paliers rien ne bouge&nbsp;: le niveau monte, l'outil attend le cran suivant.</p>
<h4>Pioche du Mineur, hache du Bûcheron, houe du Fermier</h4>
<p>Les trois suivent exactement la même échelle.</p>
<div class="tableau"><table>
<thead>
<tr>
<th>Niveau de l'outil</th>
<th>Matériau</th>
<th>Efficacité</th>
<th>Fortune</th>
</tr>
</thead>
<tbody>
<tr>
<td><strong>1</strong></td>
<td>Fer</td>
<td>II</td>
<td>I</td>
</tr>
<tr>
<td><strong>15</strong></td>
<td>Fer</td>
<td>III</td>
<td>I</td>
</tr>
<tr>
<td><strong>30</strong></td>
<td>Fer</td>
<td>IV</td>
<td>I</td>
</tr>
<tr>
<td><strong>45</strong></td>
<td>Fer</td>
<td>V</td>
<td>II</td>
</tr>
<tr>
<td><strong>60</strong></td>
<td><strong>Or</strong></td>
<td>IV</td>
<td>II</td>
</tr>
<tr>
<td><strong>75</strong></td>
<td><strong>Diamant</strong></td>
<td>IV</td>
<td>III</td>
</tr>
<tr>
<td><strong>90</strong></td>
<td><strong>Netherite</strong></td>
<td>IV</td>
<td>III</td>
</tr>
<tr>
<td><strong>100</strong></td>
<td>Netherite</td>
<td><strong>VI</strong></td>
<td><strong>IV</strong></td>
</tr>
</tbody>
</table></div>
<p class="text-muted"><small>Au niveau 60, l'Efficacité recule d'un cran en même temps que le matériau passe à l'or. Ce n'est pas une perte&nbsp;: à enchantement égal, l'or mine deux fois plus vite que le fer. L'outil accélère nettement, même si le chiffre baisse.</small></p>
<h4>Canne du Pêcheur</h4>
<p>Minecraft n'a qu'une seule canne&nbsp;: faute de matériau à faire monter, toute la progression passe par les deux enchantements.</p>
<div class="tableau"><table>
<thead>
<tr>
<th>Niveau de l'outil</th>
<th>Appât</th>
<th>Chance de la mer</th>
</tr>
</thead>
<tbody>
<tr>
<td><strong>1</strong></td>
<td>I</td>
<td>I</td>
</tr>
<tr>
<td><strong>15</strong></td>
<td>II</td>
<td>I</td>
</tr>
<tr>
<td><strong>30</strong></td>
<td>III</td>
<td>I</td>
</tr>
<tr>
<td><strong>45</strong></td>
<td>III</td>
<td>II</td>
</tr>
<tr>
<td><strong>60</strong></td>
<td>II</td>
<td>III</td>
</tr>
<tr>
<td><strong>75</strong></td>
<td>III</td>
<td>IV</td>
</tr>
<tr>
<td><strong>90</strong></td>
<td>III</td>
<td>V</td>
</tr>
<tr>
<td><strong>100</strong></td>
<td>III</td>
<td><strong>VI</strong></td>
</tr>
</tbody>
</table></div>
<p class="text-muted"><small>L'Appât est plafonné à III volontairement. Chaque niveau retire cinq secondes d'attente&nbsp;; combiné à Ligne vive III, un Appât IV ferait mordre le poisson instantanément, et une canne qui ne fait plus attendre n'est plus une canne. Toute la fin de courbe passe donc par la Chance de la mer, qui décide si la ligne ramène un trésor ou une botte crevée&nbsp;: au niveau 100 le Pêcheur ne pêche pas plus vite qu'au niveau 75, il pêche mieux.</small></p>
<p>Ces derniers niveaux d'enchantement n'existent à aucune table du jeu&nbsp;: c'est ce qui fait de l'outil de métier autre chose qu'un objet qu'on aurait pu se fabriquer. Il est aussi&nbsp;<strong>incassable</strong>, ce qui rend la Solidité inutile, et il ne peut ni être désenchanté à la meule, ni passé à l'enclume ou à la table de forge.</p>
<div class="alert alert-info"><strong>Tu ne peux pas le perdre.</strong>&nbsp;Il ne se jette pas, ne se donne pas, n'entre dans aucun coffre ni shulker, et te revient à la mort au lieu de tomber au sol. Il n'entre pas non plus dans un vase, un cadre, un pot ni les mains d'un porte-armure. Seule exception : ton&nbsp;<strong>coffre de l'Ender</strong>, où il a le droit d'aller. Il y est chez lui — c'est du rangement, pas un moyen de le faire circuler.</div>
<p class="text-muted"><small>Ce qui le fait monter : les roches et minerais pour la pioche, les bûches et planches pour la hache, chaque prise pour la canne, la terre labourée et les récoltes pour la houe. L'herbe ne compte pas.</small></p>
<h3>Le VoteParty</h3>
<p>Les votes de tout le serveur s'additionnent sur un compteur commun, visible dans la barre latérale sous ton pseudo.&nbsp;<strong>Aux 100 votes, tous les joueurs connectés reçoivent 10 000 pièces</strong>&nbsp;— et 20 000 pour les abonnés Premium.</p>
<p>Tu en profites même si tu n'as pas voté toi-même. C'est voulu : c'est ce qui fait qu'on se rappelle mutuellement de voter.</p>
<p class="text-muted"><small>Il faut être connecté au moment où il tombe. Le compteur ne se perd jamais, même quand le serveur redémarre.</small></p>
<h3>Événements</h3>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/capture</code></td>
<td>Le classement de l'Arène pendant une Capture de zone.</td>
</tr>
<tr>
<td><code>/boss</code></td>
<td>Les dégâts infligés au Colosse quand il apparaît.</td>
</tr>
<tr>
<td><code>/loterie</code></td>
<td>La loterie.</td>
</tr>
<tr>
<td><code>/duel (pseudo)</code></td>
<td>Défier quelqu'un.</td>
</tr>
<tr>
<td><code>/box</code></td>
<td>La zone des Box.</td>
</tr>
</tbody>
</table></div>
<hr>
<h2 id="les-caisses-et-l-equipement-qu-on-y-trouve">Les caisses, et l'équipement qu'on y trouve</h2>
<p>Trois caisses existent, et chacune a sa clé. Tu les ouvres à la zone des Box, avec&nbsp;<code>/box</code>.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Caisse de vote</strong></td>
<td>Sa clé se gagne en votant. Gratuite, tous les jours.</td>
</tr>
<tr>
<td><strong>Caisse rare</strong></td>
<td>Sa clé s'achète avec&nbsp;<code>/key rare</code>.</td>
</tr>
<tr>
<td><strong>Caisse légendaire</strong></td>
<td>Sa clé s'achète avec&nbsp;<code>/key legendaire</code>. C'est la seule qui contient les armures.</td>
</tr>
</tbody>
</table></div>
<h3>Est-ce vraiment mieux que le netherite ?</h3>
<p><strong>Oui, et voici pourquoi exactement.</strong>&nbsp;Ces armes et ces armures sont&nbsp;<em>construites sur du netherite</em>&nbsp;: mêmes dégâts de base, même durabilité, même armure. Ce n'est donc pas le matériau qui fait la différence.</p>
<p>Ce qui les rend supérieures, c'est qu'elles portent des&nbsp;<strong>effets propres qui s'ajoutent par-dessus tes enchantements</strong>. Une épée en rubis enchantée Tranchant V frappe donc plus fort qu'une épée en netherite enchantée Tranchant V — le bonus de l'arme vient en plus, il ne remplace rien.</p>
<p>Tu peux les enchanter, les réparer et les utiliser comme n'importe quel objet netherite.</p>
<h3>Ce que font les effets</h3>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Tranchant N</strong></td>
<td>+1 dégât, puis +0,5 par niveau supplémentaire. S'ajoute à ton enchantement.</td>
</tr>
<tr>
<td><strong>Puissance N</strong></td>
<td>Pour les arcs : +25&nbsp;% de dégâts par niveau, +25&nbsp;% de base.</td>
</tr>
<tr>
<td><strong>Solidité N</strong></td>
<td>Une usure sur N+1 seulement compte. En Solidité III, l'objet s'abîme&nbsp;<strong>quatre fois moins vite</strong>.</td>
</tr>
<tr>
<td><strong>Efficacité N</strong></td>
<td>Mine et coupe plus vite.</td>
</tr>
<tr>
<td><strong>Protection N</strong></td>
<td>4&nbsp;% de dégâts en moins par niveau. Les quatre pièces d'armure s'additionnent.</td>
</tr>
</tbody>
</table></div>
<h3>Caisse rare — les armes</h3>
<p>La caisse rare contient&nbsp;<strong>des armes uniquement</strong>. Deux familles, dont voici les chances d'apparition.</p>
<h4>En rubis&nbsp;<span class="text-muted">— 2&nbsp;% par pièce, 1&nbsp;% pour l'épée</span></h4>
<div class="tableau"><table>
<tbody>
<tr>
<td>Épée · Lance · Bâton en rubis</td>
<td>Tranchant I, Solidité III</td>
</tr>
<tr>
<td>Hache en rubis</td>
<td>Tranchant I, Efficacité III, Solidité III</td>
</tr>
<tr>
<td>Arc en rubis</td>
<td>Puissance I, Solidité III</td>
</tr>
</tbody>
</table></div>
<h4>Reine Noire&nbsp;<span class="text-muted">— 1&nbsp;% par pièce</span></h4>
<p>Un cran au-dessus du rubis.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td>Épée · Lance · Bâton de la Reine Noire</td>
<td>Tranchant II, Solidité III</td>
</tr>
<tr>
<td>Hache de la Reine Noire</td>
<td>Tranchant II, Efficacité IV, Solidité III</td>
</tr>
<tr>
<td>Arc de la Reine Noire</td>
<td>Puissance II, Solidité III</td>
</tr>
</tbody>
</table></div>
<p>Le reste de la caisse est fait de butin classique : boîte de Shulker, bloc de netherite, élytres, balise, générateurs de créatures — et 1&nbsp;% de chance de tomber sur un&nbsp;<strong>compagnon mini-dragon</strong>.</p>
<h3>Caisse légendaire — l'équipement Éternel</h3>
<p>C'est là que se trouvent&nbsp;<strong>les armures</strong>, et les armes les plus fortes du serveur.</p>
<h4>La Panoplie éternelle&nbsp;<span class="text-muted">— 0,50&nbsp;% par pièce</span></h4>
<p>Casque, plastron, jambières et bottes, chacun en&nbsp;<strong>Protection II</strong>&nbsp;et Solidité III.</p>
<p>Portée en entier, elle donne&nbsp;<strong>32&nbsp;% de dégâts en moins</strong>&nbsp;— les quatre pièces s'additionnent — et, tant que les quatre sont sur toi,&nbsp;<strong>Vitesse II et Force I en permanence</strong>. Retire une seule pièce et le bonus d'ensemble s'éteint.</p>
<h4>Les armes éternelles&nbsp;<span class="text-muted">— 1&nbsp;% par arme</span></h4>
<div class="tableau"><table>
<tbody>
<tr>
<td>Grande épée · Odachi · Faux double · Lance de guerre · Masse cloutée</td>
<td>Tranchant IV, Solidité III</td>
</tr>
<tr>
<td>Marteau d'hast · Marteau de guerre double · Hache de bataille (et sa version double)</td>
<td>Tranchant IV, Efficacité IV, Solidité III</td>
</tr>
<tr>
<td>Bouclier éternel&nbsp;<span class="text-muted">(2&nbsp;%)</span></td>
<td>Solidité III</td>
</tr>
</tbody>
</table></div>
<h4>L'Épée du Vainqueur&nbsp;<span class="text-muted">— 0,50&nbsp;%</span></h4>
<p>La pièce la plus rare du serveur, et la plus forte :&nbsp;<strong>Tranchant V</strong>. À elle seule, elle vaut un Tranchant V gratuit — qui s'ajoute encore à celui que tu peux enchanter dessus.</p>
<hr>
<h2 id="le-nether">Le Nether</h2>
<p>Le Nether d'Éléstya n'est pas celui du jeu de base. Il tourne sous&nbsp;<strong>Incendium</strong>&nbsp;: huit biomes, cinq lieux habités, un boss, et une trentaine d'objets qu'on ne trouve nulle part ailleurs.</p>
<p>Tu y entres par <code>/monde</code>. Une fois dedans,&nbsp;<code>/rtp</code> te déplace au hasard.</p>
<h3>Les huit biomes</h3>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Terres cendrées</strong></td>
<td>C'est là que se dresse la Forteresse du Roi Piglin.</td>
</tr>
<tr>
<td><strong>Dunes Infernales</strong></td>
<td>Le désert du Nether, et ses Blazes du Désert.</td>
</tr>
<tr>
<td><strong>Plaines de Quartz</strong></td>
<td>Les Frères squelettes, Torte, et les Bébés Ghasts.</td>
</tr>
<tr>
<td><strong>Terrils Toxiques</strong></td>
<td>Slimes toxiques et Réacteur. Le coin le plus hostile.</td>
</tr>
<tr>
<td><strong>Vallée Larmoyante</strong></td>
<td>Le passage entre les cendres et les forêts.</td>
</tr>
<tr>
<td><strong>Forêt Fanée</strong>&nbsp;·&nbsp;<strong>Forêt Inversée</strong></td>
<td>Les deux forêts du Nether, l'une morte, l'autre à l'envers.</td>
</tr>
<tr>
<td><strong>Deltas Volcaniques</strong></td>
<td>Coulées de lave et basalte.</td>
</tr>
</tbody>
</table></div>
<h3>Ce que tu peux en rapporter</h3>
<p>Chaque objet ci-dessous a&nbsp;<strong>un seul endroit d'où il vient</strong>. Rien de tout ça ne s'achète, et rien ne tombe au hasard en creusant&nbsp;: il faut aller le chercher.</p>
<h4>L'Enfer Grondant&nbsp;<span class="text-muted">— le boss</span></h4>
<p>Le combat le plus dur du Nether, et le plus rentable. Tu ne peux pas quitter l'arène pendant sa phase finale.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Trace-Flammes</strong>&nbsp;<span class="text-muted">(arc)</span></td>
<td>Plus tu charges, plus la flèche frappe fort. Les flèches spectrales laissent une traînée de flammes.</td>
</tr>
<tr>
<td><strong>Tempête de feu</strong>&nbsp;<span class="text-muted">(arbalète)</span></td>
<td>Transforme les flèches spectrales en attaque électrique.</td>
</tr>
<tr>
<td><strong>Bouclier Nécrotique</strong></td>
<td>Répond aux assauts par une explosion d'agonie.</td>
</tr>
<tr>
<td><strong>Bouclier Prismatique</strong></td>
<td>Renvoie l'attaque en une étincelle lumineuse.</td>
</tr>
<tr>
<td><strong>Plume Infernale</strong></td>
<td>Forgée dans les restes de ses boucliers. Sert à fabriquer les Ailes Infernales.</td>
</tr>
</tbody>
</table></div>
<h4>La Forteresse du Roi Piglin&nbsp;<span class="text-muted">— Terres cendrées</span></h4>
<p>Une place forte tenue par des Piglins organisés&nbsp;: soldats, archers, forgerons, alchimistes, scouts. Fouille les tonneaux, ils ne sont pas décoratifs.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Lame Refroidissante</strong></td>
<td>Gèle les âmes en plein cœur.&nbsp;<span class="text-muted">Dans les tonneaux de la glacière.</span></td>
</tr>
<tr>
<td><strong>Poudre instable</strong></td>
<td>Émet une lumière intense une fois jetée au sol.&nbsp;<span class="text-muted">Dans les tonneaux de l'alchimiste.</span></td>
</tr>
<tr>
<td><strong>Timon de combat du Scout</strong></td>
<td>Un casque.&nbsp;<span class="text-muted">Porté par le Scout Piglin&nbsp;: il faut l'abattre.</span></td>
</tr>
<tr>
<td><strong>Élixir de Résurrection</strong>&nbsp;·&nbsp;<strong>Breuvage des excavateurs</strong>&nbsp;·&nbsp;<strong>Brassin suspect</strong></td>
<td>Les potions rares de la forteresse.</td>
</tr>
</tbody>
</table></div>
<h4>Le Sanctuaire</h4>
<p>Un culte, ses ravageurs et ses inquisiteurs. Deux de ses membres portent quelque chose qui vaut le détour.</p>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Fureur Divine</strong>&nbsp;<span class="text-muted">(arbalète)</span></td>
<td>Invoque une spirale de flammes.&nbsp;<span class="text-muted">Tenue par le Gardien du Sanctuaire.</span></td>
</tr>
<tr>
<td><strong>Parchemin de Retour</strong></td>
<td>Te renvoie à la surface.&nbsp;<span class="text-muted">Lâché par l'Illusionniste du Sanctuaire.</span></td>
</tr>
<tr>
<td><strong>Potion de mort</strong>&nbsp;·&nbsp;<strong>Potion de Mauvais Présage</strong>&nbsp;·&nbsp;<strong>Potion de Lueur éternelle</strong></td>
<td>Les trois potions du culte.</td>
</tr>
<tr>
<td><strong>Les quatre bannières</strong></td>
<td>Serment du Sanctuaire, Bannière de la Lame, Bannière Sinistre, Serment du Coquelicot.</td>
</tr>
</tbody>
</table></div>
<h4>Le Réacteur&nbsp;<span class="text-muted">— Terrils Toxiques</span></h4>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Bouclier Radioactif</strong></td>
<td>Rejette des radiations quand tu bloques une attaque.&nbsp;<span class="text-muted">Dans le trésor.</span></td>
</tr>
<tr>
<td><strong>Combinaison anti-radiations</strong></td>
<td>Utile sur place, au milieu des déchets.&nbsp;<span class="text-muted">Dans les déchets, justement.</span></td>
</tr>
</tbody>
</table></div>
<h4>Sur les créatures, ailleurs</h4>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Torche de Démence</strong></td>
<td>Éblouit les Blazes du Désert tant qu'elle est dans ton sac.&nbsp;<span class="text-muted">Sur la Sentinelle des Tuyauteries.</span></td>
</tr>
<tr>
<td><strong>Nature fébrile</strong></td>
<td>Une graine qui fait repousser la végétation perdue du Nether.&nbsp;<span class="text-muted">Sur l'Esprit sans repos.</span></td>
</tr>
<tr>
<td><strong>Pâte à gâteau</strong></td>
<td>Le gâteau mortel de Torte.&nbsp;<span class="text-muted">Tenue par Torte, dans les Plaines de Quartz.</span></td>
</tr>
<tr>
<td><strong>Dague Écarlate</strong>&nbsp;ou&nbsp;<strong>Espadon du Sacrifice</strong></td>
<td>La dague aspire la vie de ses victimes&nbsp;; l'espadon se nourrit de&nbsp;<em>ta</em>&nbsp;santé pour frapper très fort.&nbsp;<span class="text-muted">Sur les présentoirs d'armes&nbsp;: l'un des deux, jamais les deux.</span></td>
</tr>
<tr>
<td><strong>Lame Mutilatrice Corrompue</strong></td>
<td>Lâchée par le Wither.&nbsp;<span class="text-muted">Oui, celui du jeu de base.</span></td>
</tr>
</tbody>
</table></div>
<h4>À fabriquer</h4>
<div class="tableau"><table>
<tbody>
<tr>
<td><strong>Ailes Infernales</strong></td>
<td>Une&nbsp;<strong>Plume Infernale</strong>&nbsp;+ des&nbsp;<strong>élytres</strong>, à la table de forge. Une paire d'ailes renforcées.</td>
</tr>
</tbody>
</table></div>
<p class="text-muted">&nbsp;</p>
<hr>
<h2 id="se-deplacer">Se déplacer</h2>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/spawn</code></td>
<td>Retour au point de départ.</td>
</tr>
<tr>
<td><code>/rtp</code></td>
<td>Atterrir au hasard sur la carte.</td>
</tr>
<tr>
<td><code>/monde</code></td>
<td>Choisir un monde : Survie, Ressources, Arène.</td>
</tr>
<tr>
<td><code>/sethome (nom)</code>&nbsp;·&nbsp;<code>/delhome</code>&nbsp;·&nbsp;<code>/homes</code></td>
<td>Tes résidences.</td>
</tr>
<tr>
<td><code>/tpa (pseudo)</code></td>
<td>Demander à rejoindre un joueur.</td>
</tr>
<tr>
<td><code>/tpahere (pseudo)</code></td>
<td>Lui demander de venir à toi.</td>
</tr>
<tr>
<td><code>/tpaccept</code>&nbsp;·&nbsp;<code>/tpdeny</code>&nbsp;·&nbsp;<code>/tpacancel</code></td>
<td>Répondre à une demande, ou annuler la tienne.</td>
</tr>
</tbody>
</table></div>
<p class="text-muted"><small>Un joueur qui se trouve au spawn ne peut pas être rejoint par&nbsp;<code>/tpa</code>&nbsp;: fais&nbsp;<code>/spawn</code>, tout le monde entre par la même porte.</small></p>
<hr>
<h2 id="parler-et-se-faire-aider">Parler, et se faire aider</h2>
<div class="tableau"><table>
<tbody>
<tr>
<td><code>/msg (pseudo)</code>&nbsp;·&nbsp;<code>/reply</code></td>
<td>Messages privés.</td>
</tr>
<tr>
<td><code>/ignore (pseudo)</code></td>
<td>Ne plus recevoir les messages de quelqu'un.</td>
</tr>
<tr>
<td><code>/aide</code></td>
<td>Appeler un membre du staff.</td>
</tr>
<tr>
<td><code>/menu</code></td>
<td>Le hub qui regroupe tout.</td>
</tr>
<tr>
<td><code>/trash</code></td>
<td>Une poubelle. Le contenu part à la fermeture de la fenêtre.</td>
</tr>
<tr>
<td><code>/vote</code></td>
<td>Voter pour le serveur et récupérer une clé.</td>
</tr>
<tr>
<td><code>/site</code></td>
<td>Ouvrir le site : ton profil, la boutique, le wiki et les votes.</td>
</tr>
<tr>
<td><code>/discord</code></td>
<td>Rejoindre le Discord : les annonces, l'entraide et le staff.</td>
</tr>
</tbody>
</table></div>
<div class="alert alert-info"><strong>Le Discord, c'est là que ça se passe.</strong>&nbsp;Les annonces d'évènements, les recrutements de guilde et le staff joignable rapidement.&nbsp;<a href="https://discord.gg/AexqMFPKmm" target="_blank" rel="noopener">Rejoindre le Discord</a></div>
<h3>Le PvP est consenti</h3>
<p>Personne ne peut te frapper tant que tu n'as pas activé le PvP, et tu ne peux frapper personne non plus.&nbsp;<code>/pvp on</code>&nbsp;pour entrer dedans,&nbsp;<code>/pvp off</code>&nbsp;pour en sortir.</p>
<p class="text-muted"><small>Après un coup échangé, les deux joueurs restent en PvP quinze secondes : on ne coupe pas le PvP parce qu'on est en train de perdre.</small></p>
<hr>
<h2 id="les-grades">Les grades</h2>
<p>Chaque grade conserve tout ce qu'apporte le précédent.</p>
<h3>Élestien</h3>
<p>Le grade de départ. Accès à l'intégralité du jeu : guildes, métiers, collections, économie, événements.</p>
<h3>Nova</h3>
<ul>
<li><code>/feed</code>&nbsp;— restaurer ta barre de faim</li>
<li>3 résidences · 4 annonces à l'Hôtel des Ventes · 32 % au rachat</li>
</ul>
<h3>Constellation</h3>
<ul>
<li><code>/ec</code>&nbsp;et&nbsp;<code>/ec upgrade</code>&nbsp;— ton Ender Chest à distance, et son agrandissement</li>
<li>4 résidences · 5 annonces · 34 % au rachat · téléportations en 4 secondes</li>
</ul>
<h3>Galaxie</h3>
<ul>
<li><code>/near</code>&nbsp;— qui se trouve à proximité</li>
<li><code>/xpbottle</code>&nbsp;— convertir ton expérience en bouteilles</li>
<li><code>/annonce</code>&nbsp;— publier une annonce</li>
<li>5 résidences · 6 annonces · 36 % au rachat · téléportations en 3 secondes</li>
</ul>
<h3>Maître Astral</h3>
<ul>
<li><code>/back</code>&nbsp;— revenir où tu étais</li>
<li><code>/ptime</code>&nbsp;— ton heure du jour, rien que pour toi</li>
<li><code>/fly</code>&nbsp;— voler, uniquement sur ton propre terrain claim</li>
<li>6 résidences · 7 annonces · 40 % au rachat · téléportations en 2 secondes</li>
</ul>
<hr>
<h2 id="le-grade-premium">Le grade Premium</h2>
<p>Premium ne remplace pas ton grade astral&nbsp;: il s'y ajoute. C'est un&nbsp;<strong>abonnement de 30 jours</strong>, acheté en gems dans&nbsp;<code>/boutiquegems</code>. Il ne donne aucun droit de commande&nbsp;: un grade qui se paie n'achète pas d'autorité sur le serveur.</p>
<h3>Remis à chaque paiement</h3>
<ul>
<li>1 Clé Légendaire</li>
<li>3 Clés Rares</li>
</ul>
<p class="text-muted"><small>Renouvellements compris&nbsp;: ce n'est pas une prime de première fois.</small></p>
<h3>Pendant l'abonnement</h3>
<ul>
<li>Particules exclusives au grade Premium</li>
<li>8 annonces à l'Hôtel des Ventes</li>
<li>+45 % au rachat des objets</li>
<li>Téléportation instantanée — aucune attente sur&nbsp;<code>/spawn</code>,&nbsp;<code>/warp</code>,&nbsp;<code>/home</code>&nbsp;et&nbsp;<code>/tpa</code></li>
<li><code>/premium</code>&nbsp;— une boutique de meubles réservée aux abonnés</li>
<li><code>/glow</code>&nbsp;— une lueur permanente, dans la couleur de ton choix</li>
<li><code>/craft</code>&nbsp;— un établi n'importe où</li>
<li><code>/sellinventory</code>&nbsp;— vendre tout ton inventaire d'un coup, sans ouvrir de menu</li>
<li><strong>Aucune perte d'expérience à la mort</strong></li>
<li><strong>Gains du VoteParty doublés</strong></li>
</ul>
<h3>Quand il expire</h3>
<p>Les particules s'éteignent et les bonus retombent à ceux de ton grade astral. Les&nbsp;<strong>meubles déjà achetés et les clés reçues restent à toi</strong> : un meuble est posé chez soi, on ne vient pas le reprendre.</p>
  </article>
</main>

<?php require __DIR__ . '/inc/bas.php'; ?>
