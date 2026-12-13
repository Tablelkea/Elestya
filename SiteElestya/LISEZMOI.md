# Site Eléstya (PHP + SQLite)

## Ce qu'il faut sur l'hébergement
- PHP 8.1 ou plus, avec l'extension `pdo_sqlite` (activée presque partout).
- Le dossier `data/` doit être accessible en écriture par PHP : la base `elestya.sqlite` y est créée toute seule à la première visite.
- Sur Apache, les fichiers `.htaccess` protègent `data/` et `inc/`. Sur Nginx, ils sont ignorés : bloque ces deux dossiers dans la configuration, ou déplace la base hors du dossier public (réglage `BASE_DE_DONNEES` dans `inc/config.php`).

## Premier lancement
1. Envoie tout le dossier sur l'hébergement.
2. Ouvre `inscription.php` et crée ton compte avec le pseudo `TablePasDroite` : il devient administrateur automatiquement (liste `ADMINS` dans `inc/config.php`).
3. Le panel est accessible depuis le menu de ton compte, ou sur `admin/index.php`.

## Où modifier quoi
| Quoi | Fichier |
|---|---|
| IP, Discord, administrateurs, packs (prix, gems) | `inc/config.php` |
| Menu du haut | `inc/haut.php` |
| Pied de page | `inc/bas.php` |
| Animations (neige, guirlande, vote…) | `assets/site.js` |
| Styles | `style.css` |

## Soutiens (paiement en pause)
1. Le joueur choisit un pack, valide son panier : une demande « En attente » est créée.
2. Il ouvre un ticket sur le Discord ; le staff règle le paiement avec lui.
3. Dans `admin/dons.php` : « Marquer payé », puis « Gems données » une fois les gems remises en jeu. Le joueur est notifié à chaque étape.
