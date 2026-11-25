<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Review
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // Vérifier que le compte client est actif.
    public function isActiveCustomer(int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE id = :id
              AND role = 'utilisateur'
              AND actif = 1
        ");

        $stmt->execute(['id' => $userId]);

        return $stmt->fetchColumn() !== false;
    }

    // Récupérer une commande appartenant au client.
    public function findOrder(
        int $orderId,
        int $userId
    ): ?array {
        $stmt = $this->pdo->prepare("
            SELECT c.id,
                   c.statut,
                   m.titre AS menu_titre
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
            WHERE c.id = :order_id
              AND c.utilisateur_id = :user_id
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'user_id' => $userId
        ]);

        $order = $stmt->fetch();

        return $order ?: null;
    }

    // Vérifier si un avis existe déjà.
    public function findByOrder(
        int $orderId,
        int $userId
    ): ?array {
        $stmt = $this->pdo->prepare("
            SELECT a.*
            FROM avis a
            INNER JOIN commandes c
                ON c.id = a.commande_id
            WHERE a.commande_id = :order_id
              AND c.utilisateur_id = :user_id
              AND a.utilisateur_id = c.utilisateur_id
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'user_id' => $userId
        ]);

        $review = $stmt->fetch();

        return $review ?: null;
    }

    // Enregistrer un avis en attente de modération.
    public function create(
        int $orderId,
        int $userId,
        int $note,
        string $commentaire
    ): void {
        $commentaire = trim($commentaire);

        if ($note < 1 || $note > 5) {
            throw new InvalidArgumentException(
                'La note doit être comprise entre 1 et 5.'
            );
        }

        if (
            $commentaire === '' ||
            mb_strlen($commentaire) > 2000
        ) {
            throw new InvalidArgumentException(
                'Le commentaire doit contenir entre 1 et 2000 caractères.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT c.id, c.statut
                FROM commandes c
                INNER JOIN utilisateurs u
                    ON u.id = c.utilisateur_id
                WHERE c.id = :order_id
                  AND c.utilisateur_id = :user_id
                  AND u.actif = 1
                  AND u.role = 'utilisateur'
                FOR UPDATE
            ");

            $stmt->execute([
                'order_id' => $orderId,
                'user_id' => $userId
            ]);

            $order = $stmt->fetch();

            if (!$order || $order['statut'] !== 'terminee') {
                throw new RuntimeException(
                    'Cette commande ne permet pas de déposer un avis.'
                );
            }

            if ($this->findByOrder($orderId, $userId)) {
                throw new RuntimeException(
                    'Vous avez déjà déposé un avis pour cette commande.'
                );
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO avis (
                    utilisateur_id,
                    commande_id,
                    note,
                    commentaire,
                    statut
                ) VALUES (
                    :user_id,
                    :order_id,
                    :note,
                    :commentaire,
                    'en_attente'
                )
            ");

            $stmt->execute([
                'user_id' => $userId,
                'order_id' => $orderId,
                'note' => $note,
                'commentaire' => $commentaire
            ]);

            $this->pdo->commit();

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Récupérer uniquement les avis validés.
    public function findPublished(): array
    {
        $stmt = $this->pdo->query("
            SELECT a.note,
                   a.commentaire,
                   a.date_creation,
                   u.prenom,
                   m.titre AS menu_titre
            FROM avis a
            INNER JOIN utilisateurs u
                ON u.id = a.utilisateur_id
            INNER JOIN commandes c
                ON c.id = a.commande_id
            INNER JOIN menus m
                ON m.id = c.menu_id
            WHERE a.statut = 'valide'
            ORDER BY a.date_creation DESC, a.id DESC
        ");

        return $stmt->fetchAll();
    }
}