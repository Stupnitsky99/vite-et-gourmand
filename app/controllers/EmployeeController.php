<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Employee.php';

class EmployeeController
{
    private Employee $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
    }

    // Sécuriser toutes les actions de l'espace employé.
    private function requireEmployee(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        if (
            ($_SESSION['user_role'] ?? '') !== 'employe' ||
            !$this->employeeModel->isEmployee(
                (int) $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit('Accès réservé aux employés.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }
    }

    // Afficher le tableau de bord.
    public function index(): void
    {
        $this->requireEmployee();

        $status = $_GET['statut'] ?? '';
        $client = $_GET['client'] ?? '';

        $status = is_string($status) ? trim($status) : '';
        $client = is_string($client) ? trim($client) : '';

        $orders = $this->employeeModel->findOrders(
            $status,
            $client
        );

        $statistics = $this->employeeModel->getStatistics();

        $transitions = Employee::TRANSITIONS;

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = 'Espace employé - Vite & Gourmand';

        require __DIR__ . '/../views/employee/dashboard.php';
    }

    // Enregistrer un changement de statut.
    public function updateStatus(int $orderId): void
    {
        $this->requireEmployee();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }

        $status = $_POST['statut'] ?? '';

        if (!is_string($status) || $status === '') {
            http_response_code(422);
            exit('Statut invalide.');
        }

        try {
            $this->employeeModel->updateStatus(
                $orderId,
                $status
            );

            header('Location: /employe', true, 303);
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(500);
            echo 'Une erreur technique est survenue.';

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
    $this->requireEmployee();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        return;
    }

    // Protection CSRF.
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Jeton de sécurité invalide.');
    }

    $reason = $_POST['motif_annulation'] ?? '';
    $contactMode = $_POST['mode_contact_annulation'] ?? '';

    if (
        !is_string($reason) ||
        trim($reason) === '' ||
        !is_string($contactMode) ||
        !in_array($contactMode, ['telephone', 'email'], true)
    ) {
        http_response_code(422);
        exit('Le motif et le mode de contact sont obligatoires.');
    }

    try {
        $this->employeeModel->cancelOrder(
            $orderId,
            $reason,
            $contactMode
        );

        header('Location: /employe', true, 303);
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());

        http_response_code(500);
        echo 'Une erreur technique est survenue.';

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