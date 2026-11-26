<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

class Employee
{
    private PDO $pdo;

    public const TRANSITIONS = [
        'en_attente' => ['acceptee'],
        'acceptee' => ['en_preparation'],
        'en_preparation' => ['en_livraison'],
        'en_livraison' => ['livree'],
        'livree' => ['attente_retour_materiel', 'terminee'], 'attente_retour_materiel' => ['terminee'],
        'terminee' => [],
        'annulee' => [],
        'refusee' => []
    ];

    public const CANCELLABLE_STATUSES = [
    'en_attente',
    'acceptee',
    'en_preparation'
    ];

    public function __construct()
    {
        $this->pdo = Database::connect();
    }

    // Récupérer les commandes avec filtres.
    public function findOrders(
        string $status = '',
        string $client = ''
    ): array {
        $sql = "
            SELECT c.*,
                   m.titre AS menu_titre,
                   u.nom,
                   u.prenom,
                   u.email,
                   u.telephone
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
            INNER JOIN utilisateurs u
                ON u.id = c.utilisateur_id
            WHERE 1 = 1
        ";

        $params = [];

        if ($status !== '') {
            $sql .= " AND c.statut = :statut";
            $params['statut'] = $status;
        }

        if ($client !== '') {
            $sql .= "
                AND CONCAT_WS(' ', u.nom, u.prenom, u.email)
                LIKE :client
            ";

            $params['client'] = '%' . $client . '%';
        }

        $sql .= " ORDER BY c.date_creation DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Statistiques du tableau de bord.
    public function getStatistics(): array
    {
        $stmt = $this->pdo->query("
            SELECT statut, COUNT(*) AS total
            FROM commandes
            GROUP BY statut
        ");

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Vérifier les droits de l'employé.
    public function isEmployee(int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE id = :id
              AND role IN ('employe', 'administrateur')
              AND actif = 1
        ");

        $stmt->execute(['id' => $userId]);

        return (bool) $stmt->fetchColumn();
    }

    // Modifier le statut d'une commande.
    public function updateStatus(
        int $orderId,
        string $newStatus
    ): void {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT statut
                FROM commandes
                WHERE id = :id
                FOR UPDATE
            ");

            $stmt->execute(['id' => $orderId]);

            $currentStatus = $stmt->fetchColumn();

            if ($currentStatus === false) {
                throw new RuntimeException(
                    'Commande introuvable.'
                );
            }

            $allowed = self::TRANSITIONS[$currentStatus] ?? [];

            if (!in_array($newStatus, $allowed, true)) {
                throw new RuntimeException(
                    'Changement de statut non autorisé.'
                );
            }

            $stmt = $this->pdo->prepare("
                UPDATE commandes
                SET statut = :statut
                WHERE id = :id
            ");

            $stmt->execute([
                'statut' => $newStatus,
                'id' => $orderId
            ]);

            $stmt = $this->pdo->prepare("
                INSERT INTO historique_statuts (
                    commande_id,
                    statut
                ) VALUES (
                    :commande_id,
                    :statut
                )
            ");

            $stmt->execute([
                'commande_id' => $orderId,
                'statut' => $newStatus
            ]);

            $this->pdo->commit();

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Annuler une commande par un employé.
public function cancelOrder(
    int $orderId,
    string $reason,
    string $contactMode
): void {
    $reason = trim($reason);

    if (
        $orderId <= 0 ||
        $reason === '' ||
        !in_array($contactMode, ['telephone', 'email'], true)
    ) {
        throw new InvalidArgumentException(
            'Informations d’annulation invalides.'
        );
    }

    try {
        $this->pdo->beginTransaction();

        // Verrouiller la commande.
        $stmt = $this->pdo->prepare("
            SELECT menu_id, statut
            FROM commandes
            WHERE id = :id
            FOR UPDATE
        ");

        $stmt->execute(['id' => $orderId]);

        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$order) {
            throw new RuntimeException(
                'Commande introuvable.'
            );
        }

        if (!in_array(
            $order['statut'],
            self::CANCELLABLE_STATUSES,
            true
        )) {
            throw new RuntimeException(
                'Cette commande ne peut plus être annulée.'
            );
        }

        // Enregistrer l'annulation.
        $stmt = $this->pdo->prepare("
            UPDATE commandes
            SET statut = 'annulee',
                motif_annulation = :motif,
                mode_contact_annulation = :contact,
                date_annulation = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            'motif' => $reason,
            'contact' => $contactMode,
            'id' => $orderId
        ]);

        // Rétablir le stock du menu.
        $stmt = $this->pdo->prepare("
            UPDATE menus
            SET stock_disponible = stock_disponible + 1
            WHERE id = :menu_id
        ");

        $stmt->execute([
            'menu_id' => (int) $order['menu_id']
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                'Impossible de rétablir le stock.'
            );
        }

        // Enregistrer dans l'historique.
        $stmt = $this->pdo->prepare("
            INSERT INTO historique_statuts (
                commande_id,
                statut
            ) VALUES (
                :commande_id,
                'annulee'
            )
        ");

        $stmt->execute([
            'commande_id' => $orderId
        ]);

        $this->pdo->commit();

    } catch (Throwable $e) {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        throw $e;
    }
}
}