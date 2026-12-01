<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../services/MailService.php';

class AdminController
{
    private Admin $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }

    // ==========================================
    // SECURITE
    // ==========================================

    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        if (
            ($_SESSION['user_role'] ?? '') !== 'administrateur' ||
            !$this->adminModel->isAdmin(
                (int) $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }
    }

    private function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }
    }

    // ==========================================
    // TABLEAU DE BORD
    // ==========================================

    public function index(): void
    {
        $this->requireAdmin();

        $statistics = $this->adminModel->getStatistics();

        $pageTitle = 'Administration - Vite & Gourmand';

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    // ==========================================
    // LISTE DES EMPLOYES
    // ==========================================

    public function employees(): void
    {
        $this->requireAdmin();

        $employees = $this->adminModel->findEmployees();

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = 'Gestion des employés';

        require __DIR__ . '/../views/admin/employees/index.php';
    }

    // ==========================================
    // FORMULAIRE DE CREATION
    // ==========================================

    public function createEmployee(): void
    {
        $this->requireAdmin();

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = 'Créer un compte employé';

        $errors = [];

        $data = [
            'nom' => '',
            'prenom' => '',
            'email' => ''
        ];

        require __DIR__ . '/../views/admin/employees/create.php';
    }

    // ==========================================
    // ENREGISTREMENT D'UN EMPLOYE
    // ==========================================

    public function storeEmployee(): void
    {
        $this->requireAdmin();
        $this->requirePost();

        $errors = [];

        $data = [
            'nom' => '',
            'prenom' => '',
            'email' => ''
        ];

        foreach (array_keys($data) as $field) {
            $value = $_POST[$field] ?? '';

            $data[$field] = is_string($value)
                ? trim($value)
                : '';
        }

        $data['email'] = strtolower($data['email']);

        $password = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (
            $data['nom'] === '' ||
            mb_strlen($data['nom']) > 100
        ) {
            $errors[] =
                'Le nom est obligatoire (100 caractères maximum).';
        }

        if (
            $data['prenom'] === '' ||
            mb_strlen($data['prenom']) > 100
        ) {
            $errors[] =
                'Le prénom est obligatoire (100 caractères maximum).';
        }

        if (
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            strlen($data['email']) > 255
        ) {
            $errors[] = 'Adresse email invalide.';
        }

        if (
            !is_string($password) ||
            strlen($password) < 12 ||
            strlen($password) > 72 ||
            str_contains($password, "\0") ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9\s]/', $password)
        ) {
            $errors[] =
                'Le mot de passe doit contenir entre 12 et 72 octets, '
                . 'une majuscule, une minuscule, '
                . 'un chiffre et un caractère spécial.';
        }

        if (
            !is_string($confirmation) ||
            $password !== $confirmation
        ) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }

        try {
            if (
                !$errors &&
                $this->adminModel->emailExists($data['email'])
            ) {
                $errors[] = 'Cette adresse email est déjà utilisée.';
            }

            if (!$errors) {
                $employeeData = $data;
                $employeeData['mot_de_passe'] = $password;

                $this->adminModel->createEmployee($employeeData);

                // Notifier le nouvel employé sans transmettre
                // son mot de passe par email.
                MailService::employeeAccount(
                    $data['email']
                );

                $_SESSION['success'] =
                    'Compte employé créé avec succès.';

                header(
                    'Location: /admin/employes',
                    true,
                    303
                );

                exit;
            }

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Cette adresse email est déjà utilisée.';
            } else {
                error_log($e->getMessage());

                http_response_code(500);
                exit('Une erreur technique est survenue.');
            }
        }

        http_response_code(422);

        $csrfToken = $_SESSION['csrf_token'];
        $pageTitle = 'Créer un compte employé';

        require __DIR__ . '/../views/admin/employees/create.php';
    }

    // ==========================================
    // ACTIVATION / DESACTIVATION
    // ==========================================

    public function updateEmployeeStatus(int $employeeId): void
    {
        $this->requireAdmin();
        $this->requirePost();

        $active = $_POST['actif'] ?? '';

        if (!in_array($active, ['0', '1'], true)) {
            http_response_code(422);
            exit('Statut invalide.');
        }

        try {
            $this->adminModel->setEmployeeActive(
                $employeeId,
                $active === '1'
            );

            $_SESSION['success'] = $active === '1'
                ? 'Compte employé activé.'
                : 'Compte employé désactivé.';

            header(
                'Location: /admin/employes',
                true,
                303
            );

            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());

            http_response_code(500);
            echo 'Une erreur technique est survenue.';

        } catch (RuntimeException $e) {
            http_response_code(404);

            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
        }
    }
}
