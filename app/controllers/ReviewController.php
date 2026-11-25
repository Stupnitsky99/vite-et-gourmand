<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Review.php';

class ReviewController
{
    private Review $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new Review();
    }

    private function requireCustomer(): int
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        if (
            ($_SESSION['user_role'] ?? '') !== 'utilisateur' ||
            !$this->reviewModel->isActiveCustomer($userId)
        ) {
            http_response_code(403);
            exit('Accès réservé aux clients.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }

        return $userId;
    }

    // Afficher le formulaire.
    public function create(int $orderId): void
    {
        $userId = $this->requireCustomer();

        $order = $this->reviewModel->findOrder(
            $orderId,
            $userId
        );

        if (!$order) {
            http_response_code(404);
            exit('Commande introuvable.');
        }

        if ($order['statut'] !== 'terminee') {
            http_response_code(409);
            exit('Cette commande doit être terminée.');
        }

        $existingReview = $this->reviewModel->findByOrder(
            $orderId,
            $userId
        );

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = 'Donner mon avis - Vite & Gourmand';

        require __DIR__ . '/../views/reviews/create.php';
    }

    // Enregistrer le formulaire.
    public function store(int $orderId): void
    {
        $userId = $this->requireCustomer();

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

        $note = filter_var(
            $_POST['note'] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 5
                ]
            ]
        );

        $commentaire = $_POST['commentaire'] ?? '';

        if (
            $note === false ||
            !is_string($commentaire)
        ) {
            http_response_code(422);
            exit('Informations invalides.');
        }

        try {
            $this->reviewModel->create(
                $orderId,
                $userId,
                $note,
                $commentaire
            );

            header(
                'Location: /commandes/' . $orderId . '/avis',
                true,
                303
            );

            exit;

        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                http_response_code(409);
                echo 'Un avis existe déjà pour cette commande.';
                return;
            }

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