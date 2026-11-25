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
            $uri = getenv('MONGODB_URI')
                ?: 'mongodb://127.0.0.1:27017';

            $databaseName = getenv('MONGODB_DATABASE')
                ?: 'vite_et_gourmand';

            $client = new Client($uri, [
                'serverSelectionTimeoutMS' => 3000
            ]);

            self::$database = $client->selectDatabase(
                $databaseName
            );
        }

        return self::$database;
    }
}
