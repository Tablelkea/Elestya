<?php
require_once __DIR__ . '/inc/auth.php';

csrf_verifier();
$_SESSION = [];
session_regenerate_id(true);
flash('ok', 'Tu es déconnecté. À bientôt sur Eléstya !');
rediriger('index.php');
