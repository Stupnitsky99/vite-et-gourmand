<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
    // Envoi centralisé des emails.
    public static function send(
        string $recipient,
        string $subject,
        string $message
    ): bool {

        try {
                                $config = parse_ini_file(
                        dirname(__DIR__, 2) . '/.env',
                        false,
                        INI_SCANNER_RAW
                    ) ?: [];

                    foreach ($config as $key => $value) {
                        if (
                            str_starts_with($key, 'SMTP_') &&
                            getenv($key) === false
                        ) {
                            putenv($key . '=' . $value);
                        }
                    }
            $mail = new PHPMailer(true);

            $mail->isSMTP();

            $mail->Host = getenv('SMTP_HOST') ?: '127.0.0.1';

            $mail->Port = (int) (
                getenv('SMTP_PORT') ?: 1025
            );

            $mail->Username = getenv('SMTP_USERNAME') ?: '';
            $mail->Password = getenv('SMTP_PASSWORD') ?: '';

            $mail->SMTPAuth = $mail->Username !== '';

            $encryption = getenv('SMTP_ENCRYPTION') ?: '';

            $mail->SMTPSecure = match ($encryption) {
                'tls' => PHPMailer::ENCRYPTION_STARTTLS,
                'ssl' => PHPMailer::ENCRYPTION_SMTPS,
                default => ''
            };

            $mail->SMTPAutoTLS = $encryption !== '';

            $mail->Timeout = 10;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                getenv('SMTP_FROM_EMAIL')
                    ?: 'contact@vite-et-gourmand.example',
                'Vite & Gourmand'
            );

            $mail->addAddress($recipient);

            $mail->isHTML(false);

            $mail->Subject = $subject;
            $mail->Body = $message;

            return $mail->send();

        } catch (Throwable $e) {

            error_log(
                'Erreur MailService : ' . $e->getMessage()
            );

            return false;
        }
    }

    // Email de bienvenue.
    public static function welcome(
        string $email,
        string $firstName
    ): bool {

        return self::send(
            $email,
            'Bienvenue chez Vite & Gourmand',
            "Bonjour {$firstName},\n\n"
            . "Votre compte a été créé avec succès.\n"
            . "Vous pouvez désormais découvrir nos menus "
            . "et passer vos commandes.\n\n"
            . "À très bientôt,\n"
            . "L'équipe Vite & Gourmand"
        );
    }

    // Confirmation de commande.
    public static function orderConfirmation(
        string $email,
        int $orderId
    ): bool {

        return self::send(
            $email,
            "Confirmation de commande #{$orderId}",
            "Bonjour,\n\n"
            . "Nous avons bien reçu votre commande "
            . "#{$orderId}.\n\n"
            . "Vous pouvez suivre son évolution "
            . "depuis votre espace personnel.\n\n"
            . "Merci pour votre confiance.\n"
            . "L'équipe Vite & Gourmand"
        );
    }

    // Invitation à déposer un avis.
    public static function reviewInvitation(
        string $email,
        int $orderId
    ): bool {

        return self::send(
            $email,
            'Votre avis nous intéresse',
            "Bonjour,\n\n"
            . "Votre commande #{$orderId} est terminée.\n"
            . "Connectez-vous à votre espace personnel "
            . "pour nous laisser une note et un commentaire.\n\n"
            . "Merci pour votre confiance.\n"
            . "L'équipe Vite & Gourmand"
        );
    }

    // Création d'un compte employé.
    public static function employeeAccount(
        string $email
    ): bool {

        return self::send(
            $email,
            'Création de votre compte employé',
            "Bonjour,\n\n"
            . "Votre compte employé Vite & Gourmand "
            . "a été créé.\n\n"
            . "Votre identifiant est : {$email}\n"
            . "Veuillez contacter votre administrateur "
            . "pour obtenir votre mot de passe.\n\n"
            . "L'équipe Vite & Gourmand"
        );
    }

    // Notification de retour du matériel.
    public static function equipmentReturn(
        string $email,
        int $orderId
    ): bool {

        return self::send(
            $email,
            "Retour du matériel - Commande #{$orderId}",
            "Bonjour,\n\n"
            . "Le matériel prêté pour votre commande "
            . "#{$orderId} doit être restitué.\n\n"
            . "Vous disposez de 10 jours ouvrés pour "
            . "le restituer.\n"
            . "Passé ce délai, des frais de 600 euros "
            . "seront appliqués conformément aux CGV.\n\n"
            . "Merci de contacter notre entreprise "
            . "pour organiser le retour.\n\n"
            . "L'équipe Vite & Gourmand"
        );
    }

    // Réinitialisation du mot de passe.
    public static function passwordReset(
        string $email,
        string $resetUrl
    ): bool {

        return self::send(
            $email,
            'Réinitialisation de votre mot de passe',
            "Bonjour,\n\n"
            . "Pour réinitialiser votre mot de passe, "
            . "utilisez le lien suivant :\n\n"
            . "{$resetUrl}\n\n"
            . "Si vous n'êtes pas à l'origine de cette "
            . "demande, ignorez ce message.\n\n"
            . "L'équipe Vite & Gourmand"
        );
    }

        // Envoi d'une demande de contact.
    public static function contact(
        string $email,
        string $title,
        string $description
    ): bool {

        $config = parse_ini_file(
            dirname(__DIR__, 2) . '/.env',
            false,
            INI_SCANNER_RAW
        ) ?: [];

        $recipient = getenv('CONTACT_EMAIL')
            ?: ($config['CONTACT_EMAIL']
                ?? 'contact@vite-et-gourmand.example');

        return self::send(
            $recipient,
            'Nouvelle demande de contact : ' . $title,
            "Nouvelle demande depuis le site Vite & Gourmand.\n\n"
            . "Email du visiteur : {$email}\n\n"
            . "Titre : {$title}\n\n"
            . "Description :\n{$description}\n"
        );
    }
}
