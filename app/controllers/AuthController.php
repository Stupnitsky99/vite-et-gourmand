<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $data = [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'adresse' => trim($_POST['adresse'] ?? ''),
            'mot_de_passe' => $_POST['mot_de_passe'] ?? '',
        ];

        foreach ($data as $value) {
            if ($value === '') {
                http_response_code(422);
                echo 'Tous les champs sont obligatoires.';
                return;
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(422);
            echo 'Adresse email invalide.';
            return;
        }

        if (strlen($data['mot_de_passe']) < 12) {
            http_response_code(422);
            echo 'Le mot de passe doit contenir au moins 12 caractères.';
            return;
        }

        if ($this->userModel->findByEmail($data['email'])) {
            http_response_code(409);
            echo 'Cette adresse email est déjà utilisée.';
            return;
        }

        $this->userModel->create($data);

        http_response_code(201);
        echo 'Inscription réussie.';
    }


    // Afficher le formulaire de connexion
    public function showLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!empty($_SESSION['user_id'])) {
            header('Location: /menus');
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

        $user = $this->userModel->findByEmail($email);

        if (
            !$user ||
            !(bool) $user['actif'] ||
            !password_verify(
                $password,
                $user['mot_de_passe']
            )
        ) {
            http_response_code(401);
            echo 'Identifiants incorrects.';
            return;
        }

        // Renouveler l'identifiant de session
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_prenom'] = $user['prenom'];

        // Invalider le jeton de connexion
        unset($_SESSION['login_csrf_token']);

        header('Location: /menus', true, 303);
        exit;
    }


    public function logout(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        return;
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];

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

    header('Location: /');
    exit;
}
}