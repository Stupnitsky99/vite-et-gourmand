<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Management.php';
require_once __DIR__ . '/../models/Employee.php';

class ManagementController
{
    private Management $management;
    private Employee $employee;

    public function __construct()
    {
        $this->management = new Management();
        $this->employee = new Employee();
    }

    // ==========================================
    // SECURITE
    // ==========================================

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
            !in_array($_SESSION['user_role'] ?? '', ['employe', 'administrateur'], true) ||
            !$this->employee->isEmployee(
                (int) $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit('Accès interdit.');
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
    // HORAIRES
    // ==========================================

    public function horaires(): void
    {
        $this->requireEmployee();

        $horaires = $this->management->findHoraires();
        $jours = Management::JOURS;
        $csrfToken = $_SESSION['csrf_token'];
        $pageTitle = 'Gestion des horaires';

        require __DIR__ . '/../views/employee/horaires/index.php';
    }

    public function saveHoraires(): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $horaires = [];
            $submitted = $_POST['horaires'] ?? [];

            if (!is_array($submitted)) {
                throw new InvalidArgumentException(
                    'Horaires invalides.'
                );
            }

            foreach (Management::JOURS as $jour) {

                $data = $submitted[$jour] ?? null;

                if (!is_array($data)) {
                    throw new InvalidArgumentException(
                        'Jour manquant : ' . $jour
                    );
                }

                $ferme = ($data['ferme'] ?? '') === '1';

                $ouverture = $data['ouverture'] ?? '';
                $fermeture = $data['fermeture'] ?? '';

                if ($ferme) {
                    $ouverture = null;
                    $fermeture = null;

                } elseif (
                    !$this->validTime($ouverture) ||
                    !$this->validTime($fermeture) ||
                    $fermeture <= $ouverture
                ) {
                    throw new InvalidArgumentException(
                        'Horaires invalides pour le ' . $jour
                    );
                }

                $horaires[] = [
                    'jour' => $jour,
                    'ouverture' => $ouverture,
                    'fermeture' => $fermeture,
                    'ferme' => $ferme ? 1 : 0
                ];
            }

            $this->management->saveHoraires($horaires);

            $_SESSION['success'] =
                'Horaires enregistrés avec succès.';

            header('Location: /employe/horaires', true, 303);
            exit;

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    private function validTime(mixed $value): bool
    {
        return is_string($value) &&
            preg_match(
                '/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',
                $value
            ) === 1;
    }

    // ==========================================
    // AVIS
    // ==========================================

    public function avis(): void
    {
        $this->requireEmployee();

        $statut = $_GET['statut'] ?? 'en_attente';

        if (!in_array(
            $statut,
            ['', 'en_attente', 'valide', 'refuse'],
            true
        )) {
            $statut = 'en_attente';
        }

        $avis = $this->management->findAvis($statut);
        $csrfToken = $_SESSION['csrf_token'];
        $pageTitle = 'Gestion des avis';

        require __DIR__ . '/../views/employee/avis/index.php';
    }

    public function moderateAvis(int $id): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $statut = $_POST['statut'] ?? '';

            if (
                !is_string($statut) ||
                !in_array($statut, ['valide', 'refuse'], true)
            ) {
                throw new InvalidArgumentException(
                    'Statut invalide.'
                );
            }

            $this->management->moderateAvis($id, $statut);

            $_SESSION['success'] =
                'Avis traité avec succès.';

            header('Location: /employe/avis', true, 303);
            exit;

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    private function handleError(Throwable $e): void
    {
        if ($e instanceof PDOException) {
            error_log($e->getMessage());
            http_response_code(500);
            echo 'Une erreur de base de données est survenue.';

        } elseif ($e instanceof InvalidArgumentException) {
            http_response_code(422);

            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

        } elseif ($e instanceof RuntimeException) {
            http_response_code(409);

            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

        } else {
            error_log($e->getMessage());
            http_response_code(500);
            echo 'Une erreur technique est survenue.';
        }
    }
}
