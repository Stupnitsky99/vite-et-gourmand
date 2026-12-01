<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class AccountController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    private function requireUser(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $id = (int) ($_SESSION['user_id'] ?? 0);

        if ($id <= 0) {
            header('Location: /connexion');
            exit;
        }

        $user = $this->userModel->findById($id);

        if (
            !$user ||
            !(bool) $user['actif'] ||
            $user['role'] !== 'utilisateur'
        ) {
            http_response_code(403);
            exit('Accès interdit.');
        }

        $_SESSION['csrf_token'] ??=
            bin2hex(random_bytes(32));

        return $user;
    }

    private function render(array $data, array $errors = []): void
    {
        $csrfToken = $_SESSION['csrf_token'];

        $success = $_SESSION['account_success'] ?? '';

        unset($_SESSION['account_success']);

        $pageTitle = 'Mon compte - Vite & Gourmand';

        ob_start();
        require __DIR__ . '/../views/account/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    public function index(): void
    {
        $user = $this->requireUser();

        $this->render(User::profileData($user));
    }

    public function update(): void
    {
        $user = $this->requireUser();

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }

        $data = User::profileData($_POST);
        $errors = User::validateProfile($data);

        // Vérifier le mot de passe avant de changer l'email.
        if ($data['email'] !== $user['email']) {

            $password = $_POST['mot_de_passe_actuel'] ?? '';

            if (
                !is_string($password) ||
                !password_verify($password, $user['mot_de_passe'])
            ) {
                $errors[] =
                    'Confirmez votre mot de passe pour modifier votre email.';
            }
        }

        try {

            if (!$errors) {

                $existing = $this->userModel->findByEmail(
                    $data['email']
                );

                if (
                    $existing &&
                    (int) $existing['id'] !== (int) $user['id']
                ) {
                    $errors[] = 'Cette adresse email est déjà utilisée.';
                }
            }

            if (!$errors) {

                if (!$this->userModel->updateProfile(
                    (int) $user['id'],
                    $data
                )) {
                    throw new RuntimeException(
                        'Modification impossible.'
                    );
                }

                $_SESSION['user_prenom'] = $data['prenom'];

                $_SESSION['account_success'] =
                    'Vos informations ont été mises à jour.';

                header('Location: /mon-compte', true, 303);
                exit;
            }

        } catch (PDOException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Cette adresse email est déjà utilisée.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Une erreur technique est survenue.';
            }

        } catch (RuntimeException $e) {

            error_log($e->getMessage());
            $errors[] = 'Une erreur technique est survenue.';
        }

        http_response_code(422);

        $this->render($data, $errors);
    }
}