<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Statistics.php';

class StatisticsController
{
    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $adminModel = new Admin();

        if (
            ($_SESSION['user_role'] ?? '') !== 'administrateur' ||
            !$adminModel->isAdmin((int) $_SESSION['user_id'])
        ) {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }
    }

    private function validateDate(string $value): bool
    {
        if ($value === '') {
            return true;
        }

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value
        );

        return $date !== false
            && $date->format('Y-m-d') === $value;
    }

    public function index(): void
    {
        $this->requireAdmin();

        $pageTitle = 'Statistiques - Vite & Gourmand';

        $menuId = null;
        $dateStart = '';
        $dateEnd = '';

        $menus = [];
        $statistics = [];
        $errors = [];

        $totalOrders = 0;
        $totalPeople = 0;
        $totalRevenue = 0;

        $rawMenuId = $_GET['menu_id'] ?? '';

        if ($rawMenuId !== '') {

            $validatedMenuId = filter_var(
                $rawMenuId,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($validatedMenuId === false) {
                $errors[] = 'Menu invalide.';
            } else {
                $menuId = $validatedMenuId;
            }
        }

        $rawDateStart = $_GET['date_debut'] ?? '';
        $rawDateEnd = $_GET['date_fin'] ?? '';

        if (
            !is_string($rawDateStart) ||
            !is_string($rawDateEnd)
        ) {
            $errors[] = 'Dates invalides.';
        } else {
            $dateStart = $rawDateStart;
            $dateEnd = $rawDateEnd;
        }

        if (
            !$this->validateDate($dateStart) ||
            !$this->validateDate($dateEnd)
        ) {
            $errors[] = 'Format de date invalide.';
        }

        if (
            $dateStart !== '' &&
            $dateEnd !== '' &&
            $dateStart > $dateEnd
        ) {
            $errors[] =
                'La date de début doit précéder la date de fin.';
        }

        try {

            $model = new Statistics();

            $menus = $model->getMenus();

            if ($errors === []) {

                $model->synchronize();

                $statistics = $model->getStatistics(
                    $menuId,
                    $dateStart,
                    $dateEnd
                );

                foreach ($statistics as $row) {

                    $totalOrders +=
                        (int) $row['nombre_commandes'];

                    $totalPeople +=
                        (int) $row['nombre_personnes'];

                    $totalRevenue +=
                        (int) $row['chiffre_affaires_centimes'];
                }

            } else {
                http_response_code(422);
            }

        } catch (Throwable $e) {

            error_log(
                'Erreur statistiques : ' . $e->getMessage()
            );

            http_response_code(503);

            $errors[] =
                'Les statistiques sont temporairement indisponibles.';
        }

        require __DIR__ .
            '/../views/admin/statistics/index.php';
    }
}
