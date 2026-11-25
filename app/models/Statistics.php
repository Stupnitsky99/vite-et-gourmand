<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/MongoDatabase.php';

use MongoDB\Collection;

class Statistics
{
    private PDO $pdo;
    private Collection $collection;

    public function __construct()
    {
        $this->pdo = Database::connect();

        $this->collection = MongoDatabase::getConnection()
            ->selectCollection('commandes_statistics');
    }

    // Synchroniser les commandes MySQL vers MongoDB.
    public function synchronize(): void
    {
        $stmt = $this->pdo->query("
            SELECT
                c.id,
                c.menu_id,
                m.titre AS menu_titre,
                c.nombre_personnes,
                c.prix_total,
                c.statut,
                c.date_creation,
                c.date_prestation
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
        ");

        $operations = [];

        while ($order = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $document = [
                'menu_id' => (int) $order['menu_id'],
                'menu_titre' => $order['menu_titre'],
                'nombre_personnes' =>
                    (int) $order['nombre_personnes'],
                'prix_total_centimes' =>
                    (int) round((float) $order['prix_total'] * 100),
                'statut' => $order['statut'],
                'date_commande' =>
                    substr($order['date_creation'], 0, 10),
                'date_prestation' => $order['date_prestation']
            ];

            $operations[] = [
                'updateOne' => [
                    ['_id' => (int) $order['id']],
                    ['$set' => $document],
                    ['upsert' => true]
                ]
            ];

            if (count($operations) >= 500) {
                $this->collection->bulkWrite($operations);
                $operations = [];
            }
        }

        if ($operations !== []) {
            $this->collection->bulkWrite($operations);
        }
    }

    // Liste des menus pour le filtre.
    public function getMenus(): array
    {
        $stmt = $this->pdo->query("
            SELECT id, titre
            FROM menus
            ORDER BY titre ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Agrégation des statistiques dans MongoDB.
    public function getStatistics(
        ?int $menuId = null,
        string $dateStart = '',
        string $dateEnd = ''
    ): array {

        $match = [
            'statut' => [
                '$nin' => ['annulee', 'refusee']
            ]
        ];

        if ($menuId !== null) {
            $match['menu_id'] = $menuId;
        }

        if ($dateStart !== '') {
            $match['date_commande']['$gte'] = $dateStart;
        }

        if ($dateEnd !== '') {
            $match['date_commande']['$lte'] = $dateEnd;
        }

        $pipeline = [
            [
                '$match' => $match
            ],
            [
                '$group' => [
                    '_id' => '$menu_id',

                    'menu_titre' => [
                        '$first' => '$menu_titre'
                    ],

                    'nombre_commandes' => [
                        '$sum' => 1
                    ],

                    'nombre_personnes' => [
                        '$sum' => '$nombre_personnes'
                    ],

                    'chiffre_affaires_centimes' => [
                        '$sum' => [
                            '$cond' => [
                                [
                                    '$eq' => [
                                        '$statut',
                                        'terminee'
                                    ]
                                ],
                                '$prix_total_centimes',
                                0
                            ]
                        ]
                    ]
                ]
            ],
            [
                '$sort' => [
                    'nombre_commandes' => -1,
                    'menu_titre' => 1
                ]
            ]
        ];

        $cursor = $this->collection->aggregate(
            $pipeline,
            [
                'typeMap' => [
                    'root' => 'array',
                    'document' => 'array'
                ]
            ]
        );

        return iterator_to_array($cursor, false);
    }
}
