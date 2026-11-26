<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/MailService.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showRegister(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . $this->getDestination(
                $_SESSION['user_role'] ?? ''
            ));
            exit;
        }

        $_SESSION['register_csrf_token'] ??=
            bin2hex(random_bytes(32));

        $data = User::profileData([]);
        $errors = [];

        $this->renderRegister($data, $errors);
    }

    private function renderRegister(
        array $data,
        array $errors
    ): void {
        $csrfToken = $_SESSION['register_csrf_token'];
        $pageTitle = 'Inscription - Vite & Gourmand';

        ob_start();
        require __DIR__ . '/../views/auth/register.php';
        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user_id'])) {
            http_response_code(403);
            return;
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['register_csrf_token']) ||
            !hash_equals(
                $_SESSION['register_csrf_token'],
                $token
            )
        ) {
            http_response_code(403);
            exit('Jeton de securite invalide.');
        }

        $data = User::profileData($_POST);
        $errors = User::validateProfile($data);

        $password = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (
            !is_string($password) ||
            strlen($password) < 12 ||
            strlen($password) > 72 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9\s]/', $password)
        ) {
            $errors[] = 'Le mot de passe ne respecte pas les conditions de securite.';
        }

        if ($password !== $confirmation) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }

        try {
            if (
                !$errors &&
                $this->userModel->findByEmail($data['email'])
            ) {
                $errors[] = 'Cette adresse email est deja utilisee.';
            }

            if (!$errors) {

                $newUser = $data;
                $newUser['mot_de_passe'] = $password;

                if (!$this->userModel->create($newUser)) {
                    throw new RuntimeException(
                        'Creation du compte impossible.'
                    );
                }

                MailService::welcome(
                    $data['email'],
                    $data['prenom']
                );

                unset($_SESSION['register_csrf_token']);

                $_SESSION['registration_success'] =
                    'Votre compte a ete cree. Vous pouvez vous connecter.';

                header('Location: /connexion', true, 303);
                exit;
            }

        } catch (PDOException $e) {

            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Cette adresse email est deja utilisee.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Une erreur technique est survenue.';
            }

        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            $errors[] = 'Une erreur technique est survenue.';
        }

        http_response_code(422);
        $this->renderRegister($data, $errors);
    }

    // Déterminer la destination selon le rôle
   private function getDestination(string $role): string
{
    return match ($role) {
        'administrateur' => '/admin',
        'employe' => '/employe',
        default => '/menus'
    };
}

    // Afficher le formulaire de connexion
    public function showLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user_id'])) {

            $destination = $this->getDestination(
                $_SESSION['user_role'] ?? ''
            );

            header('Location: ' . $destination);
            exit;
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    // Authentifier un utilisateur
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Protection CSRF
        $token = $_POST['csrf_token'] ?? null;

        if (
            !is_string($token) ||
            !isset($_SESSION['login_csrf_token']) ||
            !hash_equals(
                $_SESSION['login_csrf_token'],
                $token
            )
        ) {
            http_response_code(403);
            echo 'Jeton de sécurité invalide.';
            return;
        }

        $email = strtolower(trim(
            (string) ($_POST['email'] ?? '')
        ));

        $password = $_POST['mot_de_passe'] ?? '';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            $password === ''
        ) {
            http_response_code(422);
            echo 'Informations de connexion invalides.';
            return;
        }

        // Limiter les tentatives de connexion par session.
        $now = time();

        $attempts = $_SESSION['login_attempts'] ?? [];

        $attempts = array_values(array_filter(
            $attempts,
            static fn ($time) => $time > $now - 300
        ));

        $_SESSION['login_attempts'] = $attempts;

        if (count($attempts) >= 5) {
            http_response_code(429);
            header('Retry-After: ' . max(
                1,
                300 - ($now - min($attempts))
            ));
            echo 'Trop de tentatives. Veuillez patienter.';
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (
            !$user ||
            !(bool) $user['actif'] ||
            !password_verify(
                $password,
                $user['mot_de_passe']
            )
        ) {
            $_SESSION['login_attempts'][] = time();
            http_response_code(401);
            echo 'Identifiants incorrects.';
            return;
        }

        // Renouveler l'identifiant de session
        session_regenerate_id(true);
        unset($_SESSION['login_attempts']);

        // Enregistrer les informations de l'utilisateur
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_prenom'] = $user['prenom'];

        // Invalider le jeton de connexion
        unset($_SESSION['login_csrf_token']);

        // Renouveler le jeton CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        // Rediriger selon le rôle
        $destination = $this->getDestination($user['role']);

        header('Location: ' . $destination, true, 303);
        exit;
    }

    // Déconnecter un utilisateur
    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Verifier le jeton CSRF avant la deconnexion.
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Jeton de securite invalide.');
        }

        // Supprimer les données de session
        $_SESSION = [];

        // Supprimer le cookie de session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();

        header('Location: /', true, 303);
        exit;
    }
}