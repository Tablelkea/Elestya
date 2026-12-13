<?php
function loadEnvFile(string $path): void {
    if (!file_exists($path)) {
        return;
    }

    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException('Fichier .env invalide ou illisible.');
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);

    if ($lines === false) {
        throw new RuntimeException('Impossible de lire le fichier .env.');
    }

    foreach ($lines as $index => $line) {
        $line = trim($line);

        if ($index === 0) {
            $line = preg_replace('/^\xEF\xBB\xBF/', '', $line);
        }

        if ($line === '' || $line[0] === '#') {
            continue;
        }

        if (!preg_match('/^([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(.*)$/', $line, $matches)) {
            throw new RuntimeException('Format invalide dans le fichier .env à la ligne ' . ($index + 1) . '.');
        }

        $name = $matches[1];
        $value = trim($matches[2]);
        $quote = $value[0] ?? '';

        if ($quote === '"' || $quote === "'") {
            if (substr($value, -1) !== $quote) {
                throw new RuntimeException('Guillemets non fermés dans le fichier .env à la ligne ' . ($index + 1) . '.');
            }

            $value = substr($value, 1, -1);
        }

        if (getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

loadEnvFile(__DIR__ . '/.env');

function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = getenv('DB_DSN');
        $username = getenv('DB_USER');
        $password = getenv('DB_PASSWORD');

        if (
            $dsn === false || $dsn === '' ||
            $username === false || $username === '' ||
            $password === false
        ) {
            throw new RuntimeException('Configuration de la base de données manquante.');
        }

        $pdo = new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}