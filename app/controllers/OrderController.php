<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../services/MailService.php';

class OrderController
{
    private Order $orderModel;
    private Menu $menuModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->menuModel = new Menu();
    }

    // Vérifier que le client est connecté.
    private function requireAuth(): int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !is_int($_SESSION['user_id']) ||
            $_SESSION['user_id'] <= 0
        ) {
            http_response_code(401);
            exit('Vous devez être connecté.');
        }

        return $_SESSION['user_id'];
    }

    // Vérifier le jeton de sécurité.
    private function checkCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? null;

        return isset($_SESSION['csrf_token'])
            && is_string($_SESSION['csrf_token'])
            && is_string($token)
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Afficher le formulaire de commande.
    public function create(int $menuId): void
    {
        $this->requireAuth();

        $menu = $this->menuModel->findById($menuId);

        if (!$menu) {
            http_response_code(404);
            echo 'Menu introuvable.';
            return;
        }

        if ((int) $menu['stock_disponible'] <= 0) {
            http_response_code(409);
            echo 'Ce menu est indisponible.';
            return;
        }

        $pageTitle = 'Commander - Vite & Gourmand';

        require __DIR__ . '/../views/orders/create.php';
    }

    // Enregistrer une nouvelle commande.
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $userId = $this->requireAuth();

        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo 'Jeton de sécurité invalide.';
            return;
        }

        $menuId = filter_var(
            $_POST['menu_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $nombrePersonnes = filter_var(
            $_POST['nombre_personnes'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $prixAccepteCentimes = filter_var(
            $_POST['prix_accepte_centimes'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        $datePrestation = $_POST['date_prestation'] ?? null;
        $heureLivraison = $_POST['heure_livraison'] ?? null;
        $adresseLivraison = $_POST['adresse_livraison'] ?? null;
        $villeLivraison = $_POST['ville_livraison'] ?? null;

        if (
            $menuId === false ||
            $menuId === null ||
            $nombrePersonnes === false ||
            $nombrePersonnes === null ||
            $prixAccepteCentimes === false ||
            $prixAccepteCentimes === null ||
            !is_string($datePrestation) ||
            !is_string($heureLivraison) ||
            !is_string($adresseLivraison) ||
            !is_string($villeLivraison)
        ) {
            http_response_code(422);
            echo 'Informations de commande invalides.';
            return;
        }

        $datePrestation = trim($datePrestation);
        $heureLivraison = trim($heureLivraison);
        $adresseLivraison = trim($adresseLivraison);
        $villeLivraison = trim($villeLivraison);

        if (
            $datePrestation === '' ||
            $heureLivraison === '' ||
            $adresseLivraison === '' ||
            $villeLivraison === ''
        ) {
            http_response_code(422);
            echo 'Veuillez remplir tous les champs.';
            return;
        }

        if (
            mb_strlen($adresseLivraison) > 1000 ||
            mb_strlen($villeLivraison) > 100
        ) {
            http_response_code(422);
            echo 'Adresse ou ville de livraison trop longue.';
            return;
        }

        if (!preg_match(
            "/^[\p{L}\p{M}0-9 .,'’()-]+$/u",
            $villeLivraison
        )) {
            http_response_code(422);
            echo 'Ville de livraison invalide.';
            return;
        }

        try {
            $orderId = $this->orderModel->create(
                $userId,
                $menuId,
                $nombrePersonnes,
                $datePrestation,
                $heureLivraison,
                $adresseLivraison,
                $villeLivraison,
                $prixAccepteCentimes
            );

            // Envoyer la confirmation après validation de la commande.
                try {
                    $email = $this->orderModel->findCustomerEmail($orderId);

                    if ($email !== null) {
                        MailService::orderConfirmation(
                            $email,
                            $orderId
                        );
                    }
                } catch (Throwable $e) {
                    error_log(
                        'Erreur notification commande : '
                        . $e->getMessage()
                    );
                }

            header(
                'Location: /commandes/' . $orderId,
                true,
                303
            );
            exit;

        } catch (InvalidArgumentException $e) {
            http_response_code(422);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

        } catch (RuntimeException $e) {
            http_response_code(503);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    }

    // Afficher les commandes du client.
    public function index(): void
    {
        $userId = $this->requireAuth();

        $orders = $this->orderModel->findByUserId($userId);

        $pageTitle = 'Mes commandes - Vite & Gourmand';

        require __DIR__ . '/../views/orders/index.php';
    }

    // Afficher le détail d'une commande.
    public function show(int $orderId): void
    {
        $userId = $this->requireAuth();

        $order = $this->orderModel->findById(
            $orderId,
            $userId
        );

        if (!$order) {
            http_response_code(404);
            echo 'Commande introuvable.';
            return;
        }

        $pageTitle = 'Détail de ma commande';

        require __DIR__ . '/../views/orders/show.php';
    }

    // Verifier les droits de gestion interne.
    private function requireStaff(): void
    {
        $userId = $this->requireAuth();

        require_once __DIR__ . '/../models/Employee.php';

        $employee = new Employee();

        if (
            !in_array(
                $_SESSION['user_role'] ?? '',
                ['employe', 'administrateur'],
                true
            ) ||
            !$employee->isEmployee($userId)
        ) {
            http_response_code(403);
            exit('Acces interdit.');
        }
    }

    // Afficher le formulaire de modification.
    public function edit(int $orderId, bool $staff = false): void
    {
        $userId = $this->requireAuth();

        if ($staff) {
            $this->requireStaff();
            $order = $this->orderModel->findForStaff($orderId);
        } else {
            $order = $this->orderModel->findById($orderId, $userId);
        }

        if (!$order) {
            http_response_code(404);
            echo 'Commande introuvable.';
            return;
        }

        $allowedStatuses = $staff
            ? Order::STAFF_EDITABLE_STATUSES
            : ['en_attente'];

        if (!in_array($order['statut'], $allowedStatuses, true)) {
            http_response_code(409);
            echo 'Cette commande ne peut plus être modifiée.';
            return;
        }

        $pageTitle = 'Modifier ma commande';

        require __DIR__ . '/../views/orders/edit.php';
    }

    // Enregistrer la modification d'une commande.
    public function update(int $orderId, bool $staff = false): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $userId = $this->requireAuth();

        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo 'Jeton de sécurité invalide.';
            return;
        }

        $nombrePersonnes = filter_var(
            $_POST['nombre_personnes'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $prixAccepteCentimes = filter_var(
            $_POST['prix_accepte_centimes'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        $datePrestation = $_POST['date_prestation'] ?? null;
        $heureLivraison = $_POST['heure_livraison'] ?? null;
        $adresseLivraison = $_POST['adresse_livraison'] ?? null;
        $villeLivraison = $_POST['ville_livraison'] ?? null;

        if (
            $nombrePersonnes === false ||
            $nombrePersonnes === null ||
            $prixAccepteCentimes === false ||
            $prixAccepteCentimes === null ||
            !is_string($datePrestation) ||
            !is_string($heureLivraison) ||
            !is_string($adresseLivraison) ||
            !is_string($villeLivraison)
        ) {
            http_response_code(422);
            echo 'Informations de modification invalides.';
            return;
        }

        $datePrestation = trim($datePrestation);
        $heureLivraison = trim($heureLivraison);
        $adresseLivraison = trim($adresseLivraison);
        $villeLivraison = trim($villeLivraison);

        if (
            $datePrestation === '' ||
            $heureLivraison === '' ||
            $adresseLivraison === '' ||
            $villeLivraison === ''
        ) {
            http_response_code(422);
            echo 'Veuillez remplir tous les champs.';
            return;
        }

        if (
            mb_strlen($adresseLivraison) > 1000 ||
            mb_strlen($villeLivraison) > 100
        ) {
            http_response_code(422);
            echo 'Adresse ou ville de livraison trop longue.';
            return;
        }

        if (!preg_match(
            "/^[\p{L}\p{M}0-9 .,'’()-]+$/u",
            $villeLivraison
        )) {
            http_response_code(422);
            echo 'Ville de livraison invalide.';
            return;
        }

        if ($staff) {
            $this->requireStaff();

            $contact = $_POST['mode_contact'] ?? '';

            if (
                !in_array($contact, ['telephone', 'email'], true) ||
                ($_POST['contact_confirme'] ?? '') !== '1'
            ) {
                http_response_code(422);
                exit('Vous devez avoir contacte le client.');
            }

            $order = $this->orderModel->findForStaff($orderId);

            if (!$order) {
                http_response_code(404);
                exit('Commande introuvable.');
            }

            $userId = (int) $order['utilisateur_id'];
        }

        try {
            $this->orderModel->update(
                $orderId,
                $userId,
                $nombrePersonnes,
                $datePrestation,
                $heureLivraison,
                $adresseLivraison,
                $villeLivraison,
                $prixAccepteCentimes,
                $staff
            );

            header(
                'Location: ' . ($staff ? '/employe' : '/commandes/' . $orderId),
                true,
                303
            );
            exit;

        } catch (InvalidArgumentException $e) {
            http_response_code(422);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

        } catch (RuntimeException $e) {
            http_response_code(409);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    }

    // Annuler une commande.
    public function cancel(int $orderId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $userId = $this->requireAuth();

        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo 'Jeton de sécurité invalide.';
            return;
        }

        if ($orderId <= 0) {
            http_response_code(422);
            echo 'Numéro de commande invalide.';
            return;
        }

        try {
            $this->orderModel->cancel($orderId, $userId);

            header(
                'Location: /commandes/' . $orderId,
                true,
                303
            );
            exit;

        } catch (InvalidArgumentException $e) {
            http_response_code(422);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

        } catch (RuntimeException $e) {
            http_response_code(409);
            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    }
}
