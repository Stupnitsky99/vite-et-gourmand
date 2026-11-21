<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Menu
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // Recuperer tous les menus disponibles
    public function findAll(): array
    {
        $sql = "
            SELECT
                m.*,
                t.libelle AS theme,
                r.libelle AS regime
            FROM menus m
            LEFT JOIN themes t ON m.theme_id = t.id
            LEFT JOIN regimes r ON m.regime_id = r.id
            WHERE m.stock_disponible > 0
            ORDER BY m.id DESC
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    // Recuperer un menu par son identifiant
    public function findById(int $id): ?array
    {
        $sql = "
            SELECT
                m.*,
                t.libelle AS theme,
                r.libelle AS regime
            FROM menus m
            LEFT JOIN themes t ON m.theme_id = t.id
            LEFT JOIN regimes r ON m.regime_id = r.id
            WHERE m.id = :id
            LIMIT 1
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $menu = $stmt->fetch();

        return $menu ?: null;
    }

    // Recuperer les plats et leurs allergenes
    public function findPlatsByMenuId(int $menuId): array
    {
        $sql = "
            SELECT
                p.id,
                p.nom,
                p.description,
                p.categorie,
                GROUP_CONCAT(
                    DISTINCT a.nom
                    ORDER BY a.nom
                    SEPARATOR ', '
                ) AS allergenes
            FROM plats p
            INNER JOIN menu_plats mp
                ON p.id = mp.plat_id
            LEFT JOIN plat_allergenes pa
                ON p.id = pa.plat_id
            LEFT JOIN allergenes a
                ON pa.allergene_id = a.id
            WHERE mp.menu_id = :menu_id
            GROUP BY
                p.id,
                p.nom,
                p.description,
                p.categorie
            ORDER BY
                CASE p.categorie
                    WHEN 'entree' THEN 1
                    WHEN 'plat' THEN 2
                    WHEN 'dessert' THEN 3
                    ELSE 4
                END,
                p.nom ASC
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'menu_id' => $menuId
        ]);

        return $stmt->fetchAll();
    }
}
