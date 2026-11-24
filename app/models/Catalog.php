<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Catalog
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // ==========================================
    // LECTURE DU CATALOGUE
    // ==========================================

    public function findMenus(): array
    {
        return $this->pdo->query("
            SELECT m.*,
                   t.libelle AS theme,
                   r.libelle AS regime
            FROM menus m
            INNER JOIN themes t ON t.id = m.theme_id
            INNER JOIN regimes r ON r.id = m.regime_id
            ORDER BY m.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findMenu(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM menus WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findPlats(): array
    {
        return $this->pdo->query("
            SELECT p.*,
                   (
                       SELECT GROUP_CONCAT(
                           a.nom ORDER BY a.nom SEPARATOR ', '
                       )
                       FROM plat_allergenes pa
                       INNER JOIN allergenes a
                           ON a.id = pa.allergene_id
                       WHERE pa.plat_id = p.id
                   ) AS allergenes
            FROM plats p
            ORDER BY p.categorie, p.nom
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPlat(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM plats WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findThemes(): array
    {
        return $this->pdo->query("
            SELECT * FROM themes ORDER BY libelle
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findRegimes(): array
    {
        return $this->pdo->query("
            SELECT * FROM regimes ORDER BY libelle
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllergenes(): array
    {
        return $this->pdo->query("
            SELECT * FROM allergenes ORDER BY nom
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findMenuPlatIds(int $menuId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT plat_id
            FROM menu_plats
            WHERE menu_id = :id
        ");

        $stmt->execute(['id' => $menuId]);

        return array_map(
            'intval',
            $stmt->fetchAll(PDO::FETCH_COLUMN)
        );
    }

    public function findPlatAllergeneIds(int $platId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT allergene_id
            FROM plat_allergenes
            WHERE plat_id = :id
        ");

        $stmt->execute(['id' => $platId]);

        return array_map(
            'intval',
            $stmt->fetchAll(PDO::FETCH_COLUMN)
        );
    }

    // ==========================================
    // CREATION ET MODIFICATION DES MENUS
    // ==========================================

    public function saveMenu(
        array $data,
        array $platIds,
        ?int $id = null
    ): int {
        $params = [
            'titre' => $data['titre'],
            'description' => $data['description'],
            'theme_id' => $data['theme_id'],
            'regime_id' => $data['regime_id'],
            'nombre_personnes_min' =>
                $data['nombre_personnes_min'],
            'prix' => $data['prix'],
            'conditions' => $data['conditions'],
            'stock_disponible' => $data['stock_disponible']
        ];

        try {
            $this->pdo->beginTransaction();

            if ($id === null) {
                $stmt = $this->pdo->prepare("
                    INSERT INTO menus (
                        titre,
                        description,
                        theme_id,
                        regime_id,
                        nombre_personnes_min,
                        prix,
                        conditions,
                        stock_disponible
                    ) VALUES (
                        :titre,
                        :description,
                        :theme_id,
                        :regime_id,
                        :nombre_personnes_min,
                        :prix,
                        :conditions,
                        :stock_disponible
                    )
                ");

                $stmt->execute($params);

                $id = (int) $this->pdo->lastInsertId();

            } else {
                $this->lockMenu($id);

                $params['id'] = $id;

                $stmt = $this->pdo->prepare("
                    UPDATE menus
                    SET titre = :titre,
                        description = :description,
                        theme_id = :theme_id,
                        regime_id = :regime_id,
                        nombre_personnes_min =
                            :nombre_personnes_min,
                        prix = :prix,
                        conditions = :conditions,
                        stock_disponible = :stock_disponible
                    WHERE id = :id
                ");

                $stmt->execute($params);
            }

            // Remplacer les associations menu-plats.

            $stmt = $this->pdo->prepare("
                DELETE FROM menu_plats
                WHERE menu_id = :id
            ");

            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare("
                INSERT INTO menu_plats (
                    menu_id,
                    plat_id
                ) VALUES (
                    :menu_id,
                    :plat_id
                )
            ");

            foreach (array_unique($platIds) as $platId) {
                $stmt->execute([
                    'menu_id' => $id,
                    'plat_id' => $platId
                ]);
            }

            $this->pdo->commit();

            return $id;

        } catch (Throwable $e) {
            $this->rollback();

            throw $e;
        }
    }

    // ==========================================
    // SUPPRESSION DES MENUS
    // ==========================================

    public function deleteMenu(int $id): void
    {
        try {
            $this->pdo->beginTransaction();

            $this->lockMenu($id);

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM commandes
                WHERE menu_id = :id
            ");

            $stmt->execute(['id' => $id]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Ce menu est associé à une commande.
                    Sa suppression est impossible.'
                );
            }

            $stmt = $this->pdo->prepare("
                DELETE FROM menus WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            $this->pdo->commit();

        } catch (Throwable $e) {
            $this->rollback();

            throw $e;
        }
    }

    // ==========================================
    // CREATION ET MODIFICATION DES PLATS
    // ==========================================

    public function savePlat(
        array $data,
        array $allergeneIds,
        ?int $id = null
    ): int {
        $params = [
            'nom' => $data['nom'],
            'description' => $data['description'],
            'categorie' => $data['categorie']
        ];

        try {
            $this->pdo->beginTransaction();

            if ($id === null) {
                $stmt = $this->pdo->prepare("
                    INSERT INTO plats (
                        nom,
                        description,
                        categorie
                    ) VALUES (
                        :nom,
                        :description,
                        :categorie
                    )
                ");

                $stmt->execute($params);

                $id = (int) $this->pdo->lastInsertId();

            } else {
                $this->lockPlat($id);

                $params['id'] = $id;

                $stmt = $this->pdo->prepare("
                    UPDATE plats
                    SET nom = :nom,
                        description = :description,
                        categorie = :categorie
                    WHERE id = :id
                ");

                $stmt->execute($params);
            }

            // Remplacer les associations plat-allergènes.

            $stmt = $this->pdo->prepare("
                DELETE FROM plat_allergenes
                WHERE plat_id = :id
            ");

            $stmt->execute(['id' => $id]);

            $stmt = $this->pdo->prepare("
                INSERT INTO plat_allergenes (
                    plat_id,
                    allergene_id
                ) VALUES (
                    :plat_id,
                    :allergene_id
                )
            ");

            foreach (
                array_unique($allergeneIds) as $allergeneId
            ) {
                $stmt->execute([
                    'plat_id' => $id,
                    'allergene_id' => $allergeneId
                ]);
            }

            $this->pdo->commit();

            return $id;

        } catch (Throwable $e) {
            $this->rollback();

            throw $e;
        }
    }

    // ==========================================
    // SUPPRESSION DES PLATS
    // ==========================================

    public function deletePlat(int $id): void
    {
        try {
            $this->pdo->beginTransaction();

            $this->lockPlat($id);

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM menu_plats
                WHERE plat_id = :id
            ");

            $stmt->execute(['id' => $id]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Ce plat est utilisé dans un menu.
                    Sa suppression est impossible.'
                );
            }

            $stmt = $this->pdo->prepare("
                DELETE FROM plats WHERE id = :id
            ");

            $stmt->execute(['id' => $id]);

            $this->pdo->commit();

        } catch (Throwable $e) {
            $this->rollback();

            throw $e;
        }
    }

    // ==========================================
    // METHODES INTERNES
    // ==========================================

    private function lockMenu(int $id): void
    {
        $stmt = $this->pdo->prepare("
            SELECT id FROM menus
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute(['id' => $id]);

        if ($stmt->fetchColumn() === false) {
            throw new RuntimeException(
                'Menu introuvable.'
            );
        }
    }

    private function lockPlat(int $id): void
    {
        $stmt = $this->pdo->prepare("
            SELECT id FROM plats
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute(['id' => $id]);

        if ($stmt->fetchColumn() === false) {
            throw new RuntimeException(
                'Plat introuvable.'
            );
        }
    }

    private function rollback(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}
