<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../services/DeliveryService.php';

class Order
{
    private PDO $pdo;
    private DeliveryService $deliveryService;

    public function __construct()
    {
        $this->pdo = Database::connect();
        $this->deliveryService = new DeliveryService();
    }

    // Récupérer l'adresse email du client d'une commande.
    public function findCustomerEmail(int $orderId): ?string
    {
        $stmt = $this->pdo->prepare("
            SELECT u.email
            FROM commandes c
            INNER JOIN utilisateurs u
                ON u.id = c.utilisateur_id
            WHERE c.id = :order_id
            LIMIT 1
        ");

        $stmt->execute([
            'order_id' => $orderId
        ]);

        $email = $stmt->fetchColumn();

        return is_string($email) ? $email : null;
    }

    // Liste des commandes d'un client.
    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, m.titre AS menu_titre
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
            WHERE c.utilisateur_id = :user_id
            ORDER BY c.id DESC
        ");

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Détail d'une commande appartenant au client.
    public function findById(
        int $orderId,
        int $userId
    ): array|false {
        $stmt = $this->pdo->prepare("
            SELECT c.*, m.titre AS menu_titre
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
            WHERE c.id = :order_id
              AND c.utilisateur_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            'order_id' => $orderId,
            'user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Convertir un prix MySQL en centimes.
    private function toCents(string $amount): int
    {
        if (!preg_match('/^\d+\.\d{2}$/', $amount)) {
            throw new RuntimeException(
                'Montant monétaire invalide.'
            );
        }

        [$euros, $centimes] = explode('.', $amount);

        return ((int) $euros * 100) + (int) $centimes;
    }

    // Convertir des centimes en prix MySQL.
    private function fromCents(int $cents): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($cents, 100),
            $cents % 100
        );
    }

    // Vérifier les informations communes.
    private function validateOrder(
        int $nombrePersonnes,
        string $datePrestation,
        string $heureLivraison,
        string $adresseLivraison,
        string $villeLivraison,
        int $prixAccepteCentimes
    ): void {
        if (
            $nombrePersonnes <= 0 ||
            $prixAccepteCentimes < 0 ||
            trim($adresseLivraison) === '' ||
            trim($villeLivraison) === ''
        ) {
            throw new InvalidArgumentException(
                'Informations de commande invalides.'
            );
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $datePrestation
        );

        if (
            !$date ||
            $date->format('Y-m-d') !== $datePrestation ||
            $date < new DateTimeImmutable('today')
        ) {
            throw new InvalidArgumentException(
                'Date de prestation invalide.'
            );
        }

        if (!preg_match(
            '/^([01][0-9]|2[0-3]):[0-5][0-9]$/',
            $heureLivraison
        )) {
            throw new InvalidArgumentException(
                'Heure de livraison invalide.'
            );
        }
    }

    // Calculer les prix à partir du menu.
    private function calculatePrices(
        array $menu,
        int $nombrePersonnes,
        int $fraisCentimes,
        int $prixAccepteCentimes
    ): array {
        $minimum = (int) $menu['nombre_personnes_min'];

        if (
            $minimum <= 0 ||
            $nombrePersonnes < $minimum
        ) {
            throw new InvalidArgumentException(
                'Nombre de personnes insuffisant.'
            );
        }

        $prixBaseCentimes = $this->toCents(
            (string) $menu['prix']
        );

        $prixMenuCentimes = intdiv(
            $prixBaseCentimes * $nombrePersonnes
                + intdiv($minimum, 2),
            $minimum
        );

        $reductionCentimes = 0;

        // Réduction de 10 % à partir de
        // cinq personnes supplémentaires.
        if ($nombrePersonnes >= $minimum + 5) {
            $reductionCentimes = intdiv(
                $prixMenuCentimes * 10 + 50,
                100
            );
        }

        $totalCentimes = $prixMenuCentimes
            - $reductionCentimes
            + $fraisCentimes;

        if ($totalCentimes !== $prixAccepteCentimes) {
            throw new InvalidArgumentException(
                'Le montant a changé. '
                . 'Veuillez recalculer votre devis.'
            );
        }

        return [
            'prix_menu' => $this->fromCents(
                $prixMenuCentimes
            ),
            'reduction' => $this->fromCents(
                $reductionCentimes
            ),
            'frais_livraison' => $this->fromCents(
                $fraisCentimes
            ),
            'prix_total' => $this->fromCents(
                $totalCentimes
            )
        ];
    }

    // Créer une commande.
    public function create(
        int $userId,
        int $menuId,
        int $nombrePersonnes,
        string $datePrestation,
        string $heureLivraison,
        string $adresseLivraison,
        string $villeLivraison,
        int $prixAccepteCentimes
    ): int {
        if ($userId <= 0 || $menuId <= 0) {
            throw new InvalidArgumentException(
                'Informations de commande invalides.'
            );
        }

        $this->validateOrder(
            $nombrePersonnes,
            $datePrestation,
            $heureLivraison,
            $adresseLivraison,
            $villeLivraison,
            $prixAccepteCentimes
        );

        // Calcul externe avant la transaction MySQL.
        $livraison = $this->deliveryService->calculate(
            trim($adresseLivraison),
            trim($villeLivraison)
        );

        $adresseComplete = trim($adresseLivraison)
            . ', '
            . $livraison['ville'];

        try {
            $this->pdo->beginTransaction();

            // Verrouiller le menu pour protéger le stock.
            $stmt = $this->pdo->prepare("
                SELECT id, prix, nombre_personnes_min,
                       stock_disponible
                FROM menus
                WHERE id = :menu_id
                FOR UPDATE
            ");

            $stmt->execute(['menu_id' => $menuId]);

            $menu = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$menu) {
                throw new InvalidArgumentException(
                    'Menu introuvable.'
                );
            }

            if ((int) $menu['stock_disponible'] <= 0) {
                throw new RuntimeException(
                    'Ce menu est indisponible.'
                );
            }

            $prices = $this->calculatePrices(
                $menu,
                $nombrePersonnes,
                (int) $livraison['frais_centimes'],
                $prixAccepteCentimes
            );

            // Enregistrer la commande.
            $stmt = $this->pdo->prepare("
                INSERT INTO commandes (
                    utilisateur_id,
                    menu_id,
                    nombre_personnes,
                    date_prestation,
                    heure_livraison,
                    adresse_livraison,
                    prix_menu,
                    reduction,
                    frais_livraison,
                    prix_total,
                    statut
                ) VALUES (
                    :user_id,
                    :menu_id,
                    :nombre_personnes,
                    :date_prestation,
                    :heure_livraison,
                    :adresse_livraison,
                    :prix_menu,
                    :reduction,
                    :frais_livraison,
                    :prix_total,
                    'en_attente'
                )
            ");

            $stmt->execute([
                'user_id' => $userId,
                'menu_id' => $menuId,
                'nombre_personnes' => $nombrePersonnes,
                'date_prestation' => $datePrestation,
                'heure_livraison' => $heureLivraison,
                'adresse_livraison' => $adresseComplete,
                'prix_menu' => $prices['prix_menu'],
                'reduction' => $prices['reduction'],
                'frais_livraison' => $prices['frais_livraison'],
                'prix_total' => $prices['prix_total']
            ]);

            $orderId = (int) $this->pdo->lastInsertId();

            // Réserver une unité du menu.
            $stmt = $this->pdo->prepare("
                UPDATE menus
                SET stock_disponible = stock_disponible - 1
                WHERE id = :menu_id
                  AND stock_disponible > 0
            ");

            $stmt->execute(['menu_id' => $menuId]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Stock insuffisant.'
                );
            }

            // Enregistrer le statut initial.
            $stmt = $this->pdo->prepare("
                INSERT INTO historique_statuts (
                    commande_id,
                    statut
                ) VALUES (
                    :commande_id,
                    'en_attente'
                )
            ");

            $stmt->execute([
                'commande_id' => $orderId
            ]);

            $this->pdo->commit();

            return $orderId;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Recuperer une commande pour la gestion interne.
    public function findForStaff(int $orderId): array|false
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, m.titre AS menu_titre,
                   u.nom, u.prenom, u.email, u.telephone
            FROM commandes c
            INNER JOIN menus m ON m.id = c.menu_id
            INNER JOIN utilisateurs u ON u.id = c.utilisateur_id
            WHERE c.id = :id
        ");

        $stmt->execute(['id' => $orderId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public const STAFF_EDITABLE_STATUSES = [
        'en_attente',
        'acceptee',
        'en_preparation'
    ];

    // Modifier une commande.
    public function update(
        int $orderId,
        int $userId,
        int $nombrePersonnes,
        string $datePrestation,
        string $heureLivraison,
        string $adresseLivraison,
        string $villeLivraison,
        int $prixAccepteCentimes,
        bool $staff = false
    ): bool {
        if ($orderId <= 0 || $userId <= 0) {
            throw new InvalidArgumentException(
                'Commande invalide.'
            );
        }

        $this->validateOrder(
            $nombrePersonnes,
            $datePrestation,
            $heureLivraison,
            $adresseLivraison,
            $villeLivraison,
            $prixAccepteCentimes
        );

        // Calculer les nouveaux frais de livraison.
        $livraison = $this->deliveryService->calculate(
            trim($adresseLivraison),
            trim($villeLivraison)
        );

        $adresseComplete = trim($adresseLivraison)
            . ', '
            . $livraison['ville'];

        try {
            $this->pdo->beginTransaction();

            // Vérifier le propriétaire et le statut.
            $stmt = $this->pdo->prepare("
                SELECT menu_id, statut
                FROM commandes
                WHERE id = :order_id
                  AND utilisateur_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'order_id' => $orderId,
                'user_id' => $userId
            ]);

            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                throw new RuntimeException(
                    'Commande introuvable.'
                );
            }

            $allowedStatuses = $staff
                ? self::STAFF_EDITABLE_STATUSES
                : ['en_attente'];

            if (!in_array($order['statut'], $allowedStatuses, true)) {
                throw new RuntimeException(
                    'Cette commande ne peut plus être modifiée.'
                );
            }

            // Récupérer le menu d'origine.
            // Le client ne peut pas en changer.
            $stmt = $this->pdo->prepare("
                SELECT id, prix, nombre_personnes_min
                FROM menus
                WHERE id = :menu_id
            ");

            $stmt->execute([
                'menu_id' => (int) $order['menu_id']
            ]);

            $menu = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$menu) {
                throw new RuntimeException(
                    'Menu introuvable.'
                );
            }

            // Recalculer les prix.
            $prices = $this->calculatePrices(
                $menu,
                $nombrePersonnes,
                (int) $livraison['frais_centimes'],
                $prixAccepteCentimes
            );

            // Enregistrer les nouvelles informations.
            $stmt = $this->pdo->prepare("
                UPDATE commandes
                SET nombre_personnes = :nombre_personnes,
                    date_prestation = :date_prestation,
                    heure_livraison = :heure_livraison,
                    adresse_livraison = :adresse_livraison,
                    prix_menu = :prix_menu,
                    reduction = :reduction,
                    frais_livraison = :frais_livraison,
                    prix_total = :prix_total
                WHERE id = :order_id
                  AND utilisateur_id = :user_id
                  AND statut = :current_status
            ");

            $stmt->execute([
                'nombre_personnes' => $nombrePersonnes,
                'date_prestation' => $datePrestation,
                'heure_livraison' => $heureLivraison,
                'adresse_livraison' => $adresseComplete,
                'prix_menu' => $prices['prix_menu'],
                'reduction' => $prices['reduction'],
                'frais_livraison' => $prices['frais_livraison'],
                'prix_total' => $prices['prix_total'],
                'order_id' => $orderId,
                'user_id' => $userId,
                'current_status' => $order['statut']
            ]);

            // Le menu et le stock restent inchangés.
            // Le statut actuel reste inchange.
            $this->pdo->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }

    // Annuler une commande encore en attente.
    public function cancel(
        int $orderId,
        int $userId
    ): bool {
        if ($orderId <= 0 || $userId <= 0) {
            throw new InvalidArgumentException(
                'Commande invalide.'
            );
        }

        try {
            $this->pdo->beginTransaction();

            // Vérifier le propriétaire et le statut.
            $stmt = $this->pdo->prepare("
                SELECT menu_id, statut
                FROM commandes
                WHERE id = :order_id
                  AND utilisateur_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'order_id' => $orderId,
                'user_id' => $userId
            ]);

            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) {
                throw new RuntimeException(
                    'Commande introuvable.'
                );
            }

            if ($order['statut'] !== 'en_attente') {
                throw new RuntimeException(
                    'Cette commande ne peut plus être annulée.'
                );
            }

            // Changer le statut.
            $stmt = $this->pdo->prepare("
                UPDATE commandes
                SET statut = 'annulee'
                WHERE id = :order_id
            ");

            $stmt->execute([
                'order_id' => $orderId
            ]);

            // Rétablir le stock.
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

            // Conserver une trace de l'annulation.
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

            return true;

        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $e;
        }
    }
}
