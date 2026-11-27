<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use MongoDB\Client;
use MongoDB\Database;

class MongoDatabase
{
    private static ?Database $database = null;

    public static function getConnection(): Database
    {
        if (self::$database === null) {
            $envPath = dirname(__DIR__, 2) . '/.env';

            if (!is_readable($envPath)) {
                throw new RuntimeException(
                    'Fichier .env introuvable.'
                );
            }

            $config = parse_ini_file(
                $envPath,
                false,
                INI_SCANNER_RAW
            );

            if ($config === false) {
                throw new RuntimeException(
                    'Impossible de lire le fichier .env.'
                );
            }

            $uri = $config['MONGODB_URI']
                ?? 'mongodb://127.0.0.1:27017';

            $databaseName = $config['MONGODB_DATABASE']
                ?? 'vite_et_gourmand';

            $client = new Client($uri, [
                'serverSelectionTimeoutMS' => 5000
            ]);

            self::$database = $client->selectDatabase(
                $databaseName
            );
        }

        return self::$database;
    }
}