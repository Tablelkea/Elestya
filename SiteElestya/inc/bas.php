<?php /* Pied de page commun à toutes les pages */ ?>

<?= file_get_contents(__DIR__ . '/_foret.html') ?>

<footer>
  <p>Eléstya, serveur Minecraft non affilié à Mojang AB.</p>
</footer>

<script src="<?= $racine ?? '' ?>assets/site.js"></script>
</body>
</html>
