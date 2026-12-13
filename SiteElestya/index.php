<?php
$titre = null;
$description = 'Serveur Minecraft survie communautaire en 1.21. Guildes, métiers, collections, arène PvP.';
$actif = '';
require __DIR__ . '/inc/haut.php';
?>
<!-- ============ Bannière ============ -->
<section class="hero">
  <div class="boules boules--gauche" aria-hidden="true"><div class="boule" style="--l:90px;--c:#E2566F;--d:0.0s"><span></span></div><div class="boule" style="--l:150px;--c:#FFD27A;--d:0.7s"><span></span></div><div class="boule" style="--l:60px;--c:#4FB286;--d:1.4s"><span></span></div></div>
  <div class="boules boules--droite" aria-hidden="true"><div class="boule" style="--l:70px;--c:#F5B3D3;--d:0.0s"><span></span></div><div class="boule" style="--l:140px;--c:#E2566F;--d:0.7s"><span></span></div><div class="boule" style="--l:100px;--c:#9EC8FF;--d:1.4s"><span></span></div></div>
  <div class="hero-in">
    <img class="hero-logo" src="assets/logo-noel-transparent.png" alt="" width="512" height="512">
    <h1><span class="h1-accueil">Bienvenue sur</span> <span class="h1-nom" data-texte="Eléstya">Eléstya</span></h1>
    <p class="hero-pitch">Serveur Minecraft survie communautaire en 1.21. Guildes, métiers, collections, arène PvP.</p>
    <a class="btn btn-grand" href="https://discord.gg/eMQQhXBxz8" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.3 4.4A19.6 19.6 0 0 0 15.4 3l-.6 1.3a18 18 0 0 0-5.6 0L8.6 3a19.5 19.5 0 0 0-4.9 1.5C.6 9.1-.3 13.6.1 18.1a19.8 19.8 0 0 0 6 3l1.3-2.1a12.8 12.8 0 0 1-2-1l.5-.4a14 14 0 0 0 12.2 0l.5.4c-.6.4-1.3.7-2 1l1.3 2.1a19.7 19.7 0 0 0 6-3c.5-5.2-.9-9.7-3.6-13.7ZM8 15.4c-1.2 0-2.2-1.1-2.2-2.4S6.8 10.6 8 10.6s2.2 1.1 2.2 2.4-1 2.4-2.2 2.4Zm8 0c-1.2 0-2.2-1.1-2.2-2.4s1-2.4 2.2-2.4 2.2 1.1 2.2 2.4-1 2.4-2.2 2.4Z"/></svg>
      Rejoindre le Discord
    </a>
  </div>

  <div class="sol-neige" aria-hidden="true">
    <svg viewBox="0 0 1440 150" preserveAspectRatio="xMidYMax slice">
      <path d="M40 33 L54 76 L26 76 Z" fill="#0D1229"/><path d="M40 33 L44 42 L36 42 Z" fill="#F4F8FF"/><path d="M40 60 L60 97 L20 97 Z" fill="#0D1229"/><path d="M40 60 L46 69 L34 69 Z" fill="#F4F8FF"/><path d="M40 86 L66 120 L14 120 Z" fill="#0D1229"/><path d="M40 86 L47 96 L33 96 Z" fill="#F4F8FF"/><rect x="37" y="120" width="6" height="10" fill="#0D1229"/><path d="M105 58 L116 90 L94 90 Z" fill="#0D1229"/><path d="M105 58 L108 65 L102 65 Z" fill="#F4F8FF"/><path d="M105 78 L120 105 L90 105 Z" fill="#0D1229"/><path d="M105 78 L109 85 L101 85 Z" fill="#F4F8FF"/><path d="M105 97 L124 122 L86 122 Z" fill="#0D1229"/><path d="M105 97 L110 104 L100 104 Z" fill="#F4F8FF"/><rect x="102" y="122" width="6" height="7" fill="#0D1229"/><path d="M165 18 L182 68 L148 68 Z" fill="#0D1229"/><path d="M165 18 L170 29 L160 29 Z" fill="#F4F8FF"/><path d="M165 49 L188 92 L142 92 Z" fill="#0D1229"/><path d="M165 49 L172 60 L158 60 Z" fill="#F4F8FF"/><path d="M165 80 L195 119 L135 119 Z" fill="#0D1229"/><path d="M165 80 L173 91 L157 91 Z" fill="#F4F8FF"/><rect x="162" y="119" width="6" height="11" fill="#0D1229"/><path d="M230 68 L239 95 L221 95 Z" fill="#0D1229"/><path d="M230 68 L233 74 L227 74 Z" fill="#F4F8FF"/><path d="M230 85 L243 108 L217 108 Z" fill="#0D1229"/><path d="M230 85 L234 91 L226 91 Z" fill="#F4F8FF"/><path d="M230 102 L246 123 L214 123 Z" fill="#0D1229"/><path d="M230 102 L235 108 L225 108 Z" fill="#F4F8FF"/><rect x="227" y="123" width="6" height="6" fill="#0D1229"/><path d="M1210 63 L1220 92 L1200 92 Z" fill="#0D1229"/><path d="M1210 63 L1213 70 L1207 70 Z" fill="#F4F8FF"/><path d="M1210 81 L1224 107 L1196 107 Z" fill="#0D1229"/><path d="M1210 81 L1214 88 L1206 88 Z" fill="#F4F8FF"/><path d="M1210 99 L1228 123 L1192 123 Z" fill="#0D1229"/><path d="M1210 99 L1215 106 L1205 106 Z" fill="#F4F8FF"/><rect x="1207" y="123" width="6" height="6" fill="#0D1229"/><path d="M1270 23 L1286 70 L1254 70 Z" fill="#0D1229"/><path d="M1270 23 L1274 34 L1266 34 Z" fill="#F4F8FF"/><path d="M1270 52 L1292 93 L1248 93 Z" fill="#0D1229"/><path d="M1270 52 L1276 63 L1264 63 Z" fill="#F4F8FF"/><path d="M1270 82 L1299 120 L1241 120 Z" fill="#0D1229"/><path d="M1270 82 L1278 92 L1262 92 Z" fill="#F4F8FF"/><rect x="1267" y="120" width="6" height="10" fill="#0D1229"/><path d="M1335 53 L1346 87 L1324 87 Z" fill="#0D1229"/><path d="M1335 53 L1338 60 L1332 60 Z" fill="#F4F8FF"/><path d="M1335 74 L1351 103 L1319 103 Z" fill="#0D1229"/><path d="M1335 74 L1339 82 L1331 82 Z" fill="#F4F8FF"/><path d="M1335 95 L1355 122 L1315 122 Z" fill="#0D1229"/><path d="M1335 95 L1341 102 L1329 102 Z" fill="#F4F8FF"/><rect x="1332" y="122" width="6" height="8" fill="#0D1229"/><path d="M1400 33 L1414 76 L1386 76 Z" fill="#0D1229"/><path d="M1400 33 L1404 42 L1396 42 Z" fill="#F4F8FF"/><path d="M1400 60 L1420 97 L1380 97 Z" fill="#0D1229"/><path d="M1400 60 L1406 69 L1394 69 Z" fill="#F4F8FF"/><path d="M1400 86 L1426 120 L1374 120 Z" fill="#0D1229"/><path d="M1400 86 L1407 96 L1393 96 Z" fill="#F4F8FF"/><rect x="1397" y="120" width="6" height="10" fill="#0D1229"/><path d="M300 83 L307 103 L293 103 Z" fill="#141B3A"/><path d="M300 83 L302 88 L298 88 Z" fill="#F4F8FF"/><path d="M300 96 L310 113 L290 113 Z" fill="#141B3A"/><path d="M300 96 L303 100 L297 100 Z" fill="#F4F8FF"/><path d="M300 108 L312 124 L288 124 Z" fill="#141B3A"/><path d="M300 108 L303 113 L297 113 Z" fill="#F4F8FF"/><rect x="297" y="124" width="6" height="4" fill="#141B3A"/><path d="M1150 80 L1157 102 L1143 102 Z" fill="#141B3A"/><path d="M1150 80 L1152 85 L1148 85 Z" fill="#F4F8FF"/><path d="M1150 93 L1160 112 L1140 112 Z" fill="#141B3A"/><path d="M1150 93 L1153 98 L1147 98 Z" fill="#F4F8FF"/><path d="M1150 107 L1163 124 L1137 124 Z" fill="#141B3A"/><path d="M1150 107 L1154 112 L1146 112 Z" fill="#F4F8FF"/><rect x="1147" y="124" width="6" height="5" fill="#141B3A"/>
      <path fill="#E6EEFC" d="M0 118 C160 98 300 128 460 112 C640 94 780 126 960 110 C1120 96 1280 122 1440 104 V150 H0 Z"/>
      <path fill="#121830" d="M0 136 C200 120 360 144 560 132 C760 118 900 142 1100 130 C1240 122 1360 134 1440 128 V150 H0 Z"/>
    </svg>
  </div>
</section>

<main class="cadre">
  <!-- ============ IP ============ -->
  <div class="ip-carte enneige">
    <span class="label">Rejoins le serveur</span>
    <code id="ip-serveur">elestya.minesr.com</code>
    <button type="button" class="btn" id="copier-ip">Copier l'IP</button>
  </div>

  <!-- ============ Dernière mise à jour ============ -->
  <section class="section maj">
    <div>
      <p class="etiquette">Dernière mise à jour</p>
      <h2>Les dragons arrivent</h2>
      <p class="chapo">Des compagnons volants viennent d'atterrir sur Éléstya. Un œuf
      se ramasse, se pose dans un coffre, se garde, et le jour où tu le
      fais éclore, ton dragon te suit partout.</p>
      <ul class="liste">
        <li>Il <strong>vole derrière toi</strong> et te regarde, au lieu
        de se traîner au sol.</li>
        <li>Il te suit <strong>d'un monde à l'autre</strong>, et dès qu'il
        décroche, il te rejoint.</li>
        <li>Il est <strong>invincible</strong>, rien ne peut te le
        prendre.</li>
        <li>Plusieurs dragons ? Tu passes de l'un à l'autre dans
        <code>/menu</code> → Cosmétiques.</li>
      </ul>
      <p class="secondaire">Deux d'entre eux se gagnent dans
      le passe de saison. Les deux autres se trouvent en caisse, un dans
      la caisse de vote, un dans la caisse rare.</p>
    </div>
    <div class="visuel enneige">
      <img src="assets/dragon-noel.jpg" alt="Un dragon compagnon en vol devant les cerisiers du spawn" loading="lazy" width="1474" height="1067">
    </div>
  </section>

  <!-- ============ Ce qui t'attend ============ -->
  <section class="section">
    <div class="titre-section">
      <h2>Ce qui t'attend</h2>
      <p>Une survie où l'on construit à plusieurs, sur
      la durée. Rien ne se gagne à la place des autres.</p>
    </div>

    <div class="cartes">
      <a class="carte enneige" href="https://xn--elstya-cva.fr/mode-de-jeu">
        <h3>Guildes &amp; métiers</h3>
        <p>Un territoire protégé, un coffre commun, cinq métiers et
        trente niveaux chacun.</p>
      </a>
      <a class="carte enneige" href="https://xn--elstya-cva.fr/quetes">
        <h3>Ouvrir le Nether</h3>
        <p>Un objectif que tout le serveur pousse ensemble. La pierre
        d'un nouveau venu compte autant que celle d'un vétéran.</p>
      </a>
      <a class="carte enneige" href="https://xn--elstya-cva.fr/evenements">
        <h3>Boss &amp; événements</h3>
        <p>Le Colosse, la Sentinelle de givre, la capture de zone et les
        concours lancés en direct.</p>
      </a>
    </div>
  </section>

  <!-- ============ Voter + Discord ============ -->
  <section class="section duo">
    <div class="carte enneige">
      <h3>Fais grandir le serveur</h3>
      <p>Chaque vote nous fait monter dans les classements. Une clé de
      vote à chaque fois, sur trois sites.</p>
      <a class="btn" href="voter.php">Voter</a>
    </div>
    <div class="carte enneige">
      <h3>Rejoins la communauté</h3>
      <p>Annonces, événements, entraide et signalements, tout passe
      par le Discord.</p>
      <a class="btn" href="https://discord.gg/eMQQhXBxz8" target="_blank" rel="noopener">Ouvrir le Discord</a>
    </div>
  </section>
</main>

<?php require __DIR__ . '/inc/bas.php'; ?>
