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

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['mot_de_passe'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if (
            !$user ||
            !(bool) $user['actif'] ||
            !password_verify($password, $user['mot_de_passe'])
        ) {
            http_response_code(401);
            echo 'Identifiants incorrects.';
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_prenom'] = $user['prenom'];

        echo 'Connexion réussie.';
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