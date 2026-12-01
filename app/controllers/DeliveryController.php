<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../services/DeliveryService.php';

class DeliveryController
{
    private Menu $menuModel;
    private DeliveryService $deliveryService;

    public function __construct()
    {
        $this->menuModel = new Menu();
        $this->deliveryService = new DeliveryService();
    }

    public function quote(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            $this->respond(405, [
                'error' => 'Méthode non autorisée.'
            ]);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !is_int($_SESSION['user_id']) ||
            $_SESSION['user_id'] <= 0
        ) {
            $this->respond(401, [
                'error' => 'Vous devez être connecté.'
            ]);
        }

        $token = $_POST['csrf_token'] ?? null;

        if (
            !isset($_SESSION['csrf_token']) ||
            !is_string($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            $this->respond(403, [
                'error' => 'Jeton de sécurité invalide.'
            ]);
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

        $adresse = $_POST['adresse_livraison'] ?? null;
        $ville = $_POST['ville_livraison'] ?? null;

        if (
            !$menuId ||
            !$nombrePersonnes ||
            !is_string($adresse) ||
            !is_string($ville)
        ) {
            $this->respond(422, [
                'error' => 'Informations invalides.'
            ]);
        }

        $adresse = trim($adresse);
        $ville = trim($ville);

        if (
            $adresse === '' ||
            $ville === '' ||
            mb_strlen($adresse) > 1000 ||
            mb_strlen($ville) > 100
        ) {
            $this->respond(422, [
                'error' => 'Adresse de livraison invalide.'
            ]);
        }

        try {
            $menu = $this->menuModel->findById($menuId);

            if (!$menu) {
                $this->respond(404, [
                    'error' => 'Menu introuvable.'
                ]);
            }

            $minimum = (int) $menu['nombre_personnes_min'];

            if (
                $minimum <= 0 ||
                $nombrePersonnes < $minimum
            ) {
                $this->respond(422, [
                    'error' => 'Nombre de personnes insuffisant.'
                ]);
            }

            $existingOrder = false;

            if (isset($_POST['order_id'])) {
                require_once __DIR__ . '/../models/Order.php';
                require_once __DIR__ . '/../models/Employee.php';

                $orderId = filter_var(
                    $_POST['order_id'],
                    FILTER_VALIDATE_INT,
                    ['options' => ['min_range' => 1]]
                );

                if (!$orderId) {
                    $this->respond(422, ['error' => 'Commande invalide.']);
                }

                $orderModel = new Order();
                $employee = new Employee();

                $staff = in_array(
                    $_SESSION['user_role'] ?? '',
                    ['employe', 'administrateur'],
                    true
                ) && $employee->isEmployee($_SESSION['user_id']);

                $order = $staff
                    ? $orderModel->findForStaff($orderId)
                    : $orderModel->findById($orderId, $_SESSION['user_id']);

                $allowed = $staff
                    ? Order::STAFF_EDITABLE_STATUSES
                    : ['en_attente'];

                if (
                    !$order ||
                    (int) $order['menu_id'] !== $menuId ||
                    !in_array($order['statut'], $allowed, true)
                ) {
                    $this->respond(403, [
                        'error' => 'Modification non autorisee.'
                    ]);
                }

                $existingOrder = true;
            }

            if (!$existingOrder && (int) $menu['stock_disponible'] <= 0) {
                $this->respond(409, [
                    'error' => 'Ce menu est indisponible.'
                ]);
            }

            $prix = (string) $menu['prix'];

            if (!preg_match('/^\d+\.\d{2}$/', $prix)) {
                throw new RuntimeException(
                    'Prix du menu invalide.'
                );
            }

            [$euros, $centimes] = explode('.', $prix);

            $prixBaseCentimes =
                (int) $euros * 100 + (int) $centimes;

            $prixMenuCentimes = intdiv(
                $prixBaseCentimes * $nombrePersonnes
                    + intdiv($minimum, 2),
                $minimum
            );

            $reductionCentimes = 0;

            if ($nombrePersonnes >= $minimum + 5) {
                $reductionCentimes = intdiv(
                    $prixMenuCentimes * 10 + 50,
                    100
                );
            }

            $livraison = $this->deliveryService->calculate(
                $adresse,
                $ville
            );

            $fraisCentimes =
                (int) $livraison['frais_centimes'];

            $totalCentimes =
                $prixMenuCentimes
                - $reductionCentimes
                + $fraisCentimes;

            $this->respond(200, [
                'prix_menu_centimes' => $prixMenuCentimes,
                'reduction_centimes' => $reductionCentimes,
                'frais_livraison_centimes' => $fraisCentimes,
                'prix_total_centimes' => $totalCentimes,
                'distance_km' => $livraison['distance_km'],
                'ville' => $livraison['ville']
            ]);

        } catch (InvalidArgumentException $e) {
            $this->respond(422, [
                'error' => $e->getMessage()
            ]);

        } catch (RuntimeException $e) {
            $this->respond(503, [
                'error' => 'Impossible de calculer le devis.'
            ]);
        }
    }

    private function respond(int $status, array $data): never
    {
        http_response_code($status);

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_THROW_ON_ERROR
        );

        exit;
    }
}
