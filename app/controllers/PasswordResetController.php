<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/PasswordReset.php';
require_once __DIR__ . '/../services/MailService.php';

class PasswordResetController
{
    private User $userModel;
    private PasswordReset $resetModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->resetModel = new PasswordReset();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['password_reset_csrf'])) {
            $_SESSION['password_reset_csrf'] =
                bin2hex(random_bytes(32));
        }

        header('Cache-Control: no-store');
        header('Referrer-Policy: no-referrer');
    }

    // Vérifier la protection CSRF.
    private function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals(
                $_SESSION['password_reset_csrf'],
                $token
            )
        ) {
            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }
    }

    // Récupérer l'adresse de l'application.
    private function getBaseUrl(): string
    {
        $config = parse_ini_file(
            dirname(__DIR__, 2) . '/.env',
            false,
            INI_SCANNER_RAW
        ) ?: [];

        return rtrim(
            getenv('APP_URL')
                ?: ($config['APP_URL']
                    ?? 'http://localhost:8000'),
            '/'
        );
    }

    // Afficher le formulaire de demande.
    public function forgot(): void
    {
        $message = $_SESSION['password_reset_message'] ?? '';

        unset($_SESSION['password_reset_message']);

        $error = '';
        $csrfToken = $_SESSION['password_reset_csrf'];

        require __DIR__
            . '/../views/auth/forgot-password.php';
    }

    // Envoyer le lien de réinitialisation.
    public function send(): void
    {
        $this->checkCsrf();

        $email = $_POST['email'] ?? '';

        $email = is_string($email)
            ? strtolower(trim($email))
            : '';

        $csrfToken = $_SESSION['password_reset_csrf'];
        $message = '';
        $error = '';

        if (
            strlen($email) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $error = 'Veuillez saisir une adresse email valide.';

            http_response_code(422);

            require __DIR__
                . '/../views/auth/forgot-password.php';

            return;
        }

        try {
            $lastRequest =
                $_SESSION['password_reset_last_request'] ?? 0;

            if (time() - $lastRequest >= 30) {

                $_SESSION['password_reset_last_request'] =
                    time();

                $user = $this->userModel->findByEmail($email);

                if ($user && (bool) $user['actif']) {

                    $token = $this->resetModel->create(
                        (int) $user['id']
                    );

                    if ($token !== null) {

                        $url = $this->getBaseUrl()
                            . '/reinitialiser-mot-de-passe'
                            . '?token='
                            . rawurlencode($token);

                        MailService::passwordReset(
                            $user['email'],
                            $url
                        );
                    }
                }
            }

        } catch (Throwable $e) {

            error_log(
                'Erreur password reset : '
                . $e->getMessage()
            );
        }

        // Ne pas révéler l'existence d'un compte.
        $_SESSION['password_reset_message'] =
            'Si un compte actif correspond à cette adresse, '
            . 'un lien de réinitialisation vous sera envoyé.';

        header('Location: /mot-de-passe-oublie', true, 303);
        exit;
    }

    // Afficher le formulaire de réinitialisation.
    public function showReset(): void
    {
        $token = $_GET['token'] ?? '';

        $token = is_string($token) ? $token : '';

        $csrfToken = $_SESSION['password_reset_csrf'];
        $error = '';

        $valid = $this->resetModel->isValid($token);

        if (!$valid) {
            http_response_code(400);
        }

        require __DIR__
            . '/../views/auth/reset-password.php';
    }

    // Enregistrer le nouveau mot de passe.
    public function reset(): void
    {
        $this->checkCsrf();

        $token = $_POST['token'] ?? '';
        $password = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        $token = is_string($token) ? $token : '';

        $csrfToken = $_SESSION['password_reset_csrf'];

        $valid = $this->resetModel->isValid($token);
        $error = '';

        if (!$valid) {

            http_response_code(400);

            require __DIR__
                . '/../views/auth/reset-password.php';

            return;
        }

        // Vérifier la complexité du mot de passe.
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

            $error =
                'Le mot de passe doit contenir entre '
                . '12 et 72 octets, une majuscule, '
                . 'une minuscule, un chiffre '
                . 'et un caractère spécial.';

        } elseif (
            !is_string($confirmation) ||
            $password !== $confirmation
        ) {

            $error =
                'Les mots de passe ne correspondent pas.';
        }

        if ($error !== '') {

            http_response_code(422);

            require __DIR__
                . '/../views/auth/reset-password.php';

            return;
        }

        try {

            $valid = $this->resetModel->reset(
                $token,
                $password
            );

            if (!$valid) {

                http_response_code(400);

                require __DIR__
                    . '/../views/auth/reset-password.php';

                return;
            }

            // Supprimer la session locale éventuelle.
            $_SESSION = [];

            session_regenerate_id(true);

            $_SESSION['password_reset_success'] =
                'Votre mot de passe a été modifié. '
                . 'Vous pouvez maintenant vous connecter.';

            header('Location: /connexion', true, 303);
            exit;

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $error = 'Une erreur technique est survenue.';

            http_response_code(500);

            require __DIR__
                . '/../views/auth/reset-password.php';
        }
    }
}