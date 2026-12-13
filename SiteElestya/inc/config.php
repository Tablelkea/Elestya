<?php
/* =========================================================
   Eléstya : réglages du site
   ========================================================= */

// Adresse du serveur et Discord
const IP_SERVEUR = 'elestya.minesr.com';
const LIEN_DISCORD = 'https://discord.gg/eMQQhXBxz8';

// Pseudos qui sont automatiquement administrateurs (à l'inscription et à chaque connexion)
const ADMINS = ['TablePasDroite'];

// Fichier de la base SQLite.
// Idéalement, place-le en dehors du dossier public du site (ex. '/home/elestya/data/elestya.sqlite').
// Par défaut il est dans data/, protégé par un .htaccess (Apache uniquement).
define('BASE_DE_DONNEES', __DIR__ . '/../data/elestya.sqlite');

// Packs de soutien (le paiement est en pause : les demandes sont traitées à la main par le staff)
const PACKS = [
    1 => ['nom' => 'Étincelle', 'prix' => 100,   'gems' => 100,   'image' => 'assets/pack-100.svg',   'desc' => 'Soutenir le serveur avec 1 euro !'],
    2 => ['nom' => 'Lueur',     'prix' => 500,   'gems' => 500,   'image' => 'assets/pack-500.svg',   'desc' => 'Soutenir le serveur avec 5 euro !'],
    3 => ['nom' => 'Éclat',     'prix' => 1000,  'gems' => 1000,  'image' => 'assets/pack-1000.svg',  'desc' => 'Soutenir le serveur avec 10 euro !'],
    4 => ['nom' => 'Aurore',    'prix' => 2500,  'gems' => 2500,  'image' => 'assets/pack-2500.svg',  'desc' => 'Soutenir le serveur avec 25 euro'],
    5 => ['nom' => 'Firmament', 'prix' => 10000, 'gems' => 10000, 'image' => 'assets/pack-10000.svg', 'desc' => 'Soutenir le serveur avec 100 euro !'],
];
// prix en centimes ; gems = quantité à donner en jeu (déduite du nom des images, à ajuster si besoin)

// Statuts possibles d'un don
const STATUTS_DON = [
    'en_attente'   => 'En attente',
    'paye'         => 'Payé',
    'gems_donnees' => 'Gems données',
    'annule'       => 'Annulé',
];

date_default_timezone_set('Europe/Paris');
