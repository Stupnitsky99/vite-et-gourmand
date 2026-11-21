<?php

declare(strict_types=1);

class Database
{
    public static function connect(): PDO
    {
        $envPath = dirname(__DIR__, 2) . '/.env';

        if (!is_readable($envPath)) {
            throw new RuntimeException('Fichier .env introuvable.');
        }

        $config = parse_ini_file($envPath, false, INI_SCANNER_RAW);

        if ($config === false) {
            throw new RuntimeException('Impossible de lire le fichier .env.');
        }

        $host = $config['DB_HOST'] ?? '127.0.0.1';
        $port = $config['DB_PORT'] ?? '3306';
        $dbName = $config['DB_NAME'] ?? '';
        $username = $config['DB_USER'] ?? '';
        $password = $config['DB_PASSWORD'] ?? '';

        $dsn = "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8mb4";

        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
