<?php

declare(strict_types=1);

require_once __DIR__ . '/../services/MailService.php';

class ContactController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['contact_csrf_token'])) {

            $_SESSION['contact_csrf_token'] =
                bin2hex(random_bytes(32));
        }
    }

    // Afficher le formulaire de contact.
    public function index(): void
    {
        $csrfToken = $_SESSION['contact_csrf_token'];

        $success = $_SESSION['contact_success'] ?? '';

        unset($_SESSION['contact_success']);

        $error = '';
        $email = '';
        $title = '';
        $description = '';

        require __DIR__ . '/../views/contact/index.php';
    }

    // Traiter et envoyer la demande de contact.
    public function send(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !hash_equals(
                $_SESSION['contact_csrf_token'],
                $token
            )
        ) {

            http_response_code(403);
            exit('Jeton de sécurité invalide.');
        }

        $csrfToken = $_SESSION['contact_csrf_token'];

        $success = '';
        $error = '';

        // Récupérer les données du formulaire.
        $email = $_POST['email'] ?? '';
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        $email = is_string($email)
            ? trim($email)
            : '';

        $title = is_string($title)
            ? trim($title)
            : '';

        $description = is_string($description)
            ? trim($description)
            : '';

        // Valider les données côté serveur.
        if (
            strlen($email) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {

            $error = 'Veuillez saisir une adresse email valide.';

        } elseif (
            mb_strlen($title) < 3 ||
            mb_strlen($title) > 150 ||
            preg_match('/[\x00-\x1F\x7F]/', $title)
        ) {

            $error =
                'Le titre doit contenir entre 3 et 150 caractères, '
                . 'sans retour à la ligne.';

        } elseif (
            mb_strlen($description) < 10 ||
            mb_strlen($description) > 5000
        ) {

            $error =
                'La description doit contenir '
                . 'entre 10 et 5 000 caractères.';
        }

        if ($error !== '') {

            http_response_code(422);

            require __DIR__ . '/../views/contact/index.php';

            return;
        }

        // Limiter les envois successifs.
        $lastRequest =
            $_SESSION['contact_last_request'] ?? 0;

        if (time() - $lastRequest < 60) {

            $error =
                'Veuillez patienter une minute '
                . 'avant de renouveler votre demande.';

            http_response_code(429);

            require __DIR__ . '/../views/contact/index.php';

            return;
        }

        $_SESSION['contact_last_request'] = time();

        // Envoyer la demande à l'entreprise.
        try {

            $sent = MailService::contact(
                $email,
                $title,
                $description
            );

            if (!$sent) {

                $error =
                    'Votre message n’a pas pu être envoyé. '
                    . 'Veuillez réessayer ultérieurement.';

                http_response_code(503);

                require __DIR__ . '/../views/contact/index.php';

                return;
            }

            $_SESSION['contact_success'] =
                'Votre message a bien été envoyé. '
                . 'Notre équipe vous répondra prochainement.';

            $_SESSION['contact_csrf_token'] =
                bin2hex(random_bytes(32));

            header('Location: /contact', true, 303);
            exit;

        } catch (Throwable $e) {

            error_log(
                'Erreur ContactController : '
                . $e->getMessage()
            );

            $error = 'Une erreur technique est survenue.';

            http_response_code(500);

            require __DIR__ . '/../views/contact/index.php';
        }
    }
}