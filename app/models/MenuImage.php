<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class MenuImage
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    public function findByMenuId(int $menuId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM menu_images
            WHERE menu_id = :menu_id
            ORDER BY ordre_affichage ASC, id ASC
        ");

        $stmt->execute([
            'menu_id' => $menuId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(
        int $id,
        int $menuId
    ): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM menu_images
            WHERE id = :id
              AND menu_id = :menu_id
        ");

        $stmt->execute([
            'id' => $id,
            'menu_id' => $menuId
        ]);

        $image = $stmt->fetch(PDO::FETCH_ASSOC);

        return $image ?: null;
    }

    public function create(
        int $menuId,
        string $chemin,
        string $texteAlternatif
    ): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO menu_images (
                menu_id,
                chemin,
                texte_alternatif,
                ordre_affichage
            ) VALUES (
                :menu_id,
                :chemin,
                :texte_alternatif,
                0
            )
        ");

        $stmt->execute([
            'menu_id' => $menuId,
            'chemin' => $chemin,
            'texte_alternatif' => $texteAlternatif
        ]);
    }

    public function delete(
        int $id,
        int $menuId
    ): void {
        $stmt = $this->pdo->prepare("
            DELETE FROM menu_images
            WHERE id = :id
              AND menu_id = :menu_id
        ");

        $stmt->execute([
            'id' => $id,
            'menu_id' => $menuId
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                'Image introuvable.'
            );
        }
    }
}
