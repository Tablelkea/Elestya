<?php
require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check($_POST['csrf'] ?? null)) {
    logout_user();
    header('Location: login.php?logout=1');
    exit;
}

header('Location: index.php');
