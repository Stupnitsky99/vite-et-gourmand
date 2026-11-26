<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Catalog.php';
require_once __DIR__ . '/../models/Employee.php';

class CatalogController
{
    private Catalog $catalog;
    private Employee $employee;

    public function __construct()
    {
        $this->catalog = new Catalog();
        $this->employee = new Employee();
    }

    // Protection de l'espace employé.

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
    // GESTION DES MENUS
    // ==========================================

    public function menus(): void
    {
        $this->requireEmployee();

        $menus = $this->catalog->findMenus();
        $csrfToken = $_SESSION['csrf_token'];
        $pageTitle = 'Gestion des menus';

        require __DIR__ . '/../views/employee/menus/index.php';
    }

    public function menuForm(?int $id = null): void
    {
        $this->requireEmployee();

        $menu = $id !== null
            ? $this->catalog->findMenu($id)
            : null;

        if ($id !== null && !$menu) {
            http_response_code(404);
            exit('Menu introuvable.');
        }

        $themes = $this->catalog->findThemes();
        $regimes = $this->catalog->findRegimes();
        $plats = $this->catalog->findPlats();

        $selectedPlats = $id !== null
            ? $this->catalog->findMenuPlatIds($id)
            : [];

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = $id !== null
            ? 'Modifier un menu'
            : 'Créer un menu';

        require __DIR__ . '/../views/employee/menus/form.php';
    }

    public function saveMenu(?int $id = null): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $data = [
                'titre' => $this->text('titre', 150),
                'description' => $this->text('description'),
                'theme_id' => $this->integer('theme_id', 1),
                'regime_id' => $this->integer('regime_id', 1),
                'nombre_personnes_min' =>
                    $this->integer('nombre_personnes_min', 1),
                'prix' => $this->price(),
                'conditions' => $this->text('conditions'),
                'stock_disponible' =>
                    $this->integer('stock_disponible', 0)
            ];

            $platIds = $this->ids('plats');

            $this->validateMenuPlats($platIds);

            $this->catalog->saveMenu(
                $data,
                $platIds,
                $id
            );

            $this->redirect(
                '/employe/menus',
                'Menu enregistré avec succès.'
            );

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    public function deleteMenu(int $id): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $this->catalog->deleteMenu($id);

            $this->redirect(
                '/employe/menus',
                'Menu supprimé avec succès.'
            );

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    // ==========================================
    // GESTION DES PLATS
    // ==========================================

    public function plats(): void
    {
        $this->requireEmployee();

        $plats = $this->catalog->findPlats();
        $csrfToken = $_SESSION['csrf_token'];
        $pageTitle = 'Gestion des plats';

        require __DIR__ . '/../views/employee/plats/index.php';
    }

    public function platForm(?int $id = null): void
    {
        $this->requireEmployee();

        $plat = $id !== null
            ? $this->catalog->findPlat($id)
            : null;

        if ($id !== null && !$plat) {
            http_response_code(404);
            exit('Plat introuvable.');
        }

        $allergenes = $this->catalog->findAllergenes();

        $selectedAllergenes = $id !== null
            ? $this->catalog->findPlatAllergeneIds($id)
            : [];

        $csrfToken = $_SESSION['csrf_token'];

        $pageTitle = $id !== null
            ? 'Modifier un plat'
            : 'Créer un plat';

        require __DIR__ . '/../views/employee/plats/form.php';
    }

    public function savePlat(?int $id = null): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $categorie = $this->text('categorie');

            if (!in_array(
                $categorie,
                ['entree', 'plat', 'dessert'],
                true
            )) {
                throw new InvalidArgumentException(
                    'Catégorie invalide.'
                );
            }

            $data = [
                'nom' => $this->text('nom', 150),
                'description' => $this->text(
                    'description',
                    10000,
                    false
                ),
                'categorie' => $categorie
            ];

            $allergeneIds = $this->ids('allergenes');

            $this->catalog->savePlat(
                $data,
                $allergeneIds,
                $id
            );

            $this->redirect(
                '/employe/plats',
                'Plat enregistré avec succès.'
            );

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    public function deletePlat(int $id): void
    {
        $this->requireEmployee();
        $this->requirePost();

        try {
            $this->catalog->deletePlat($id);

            $this->redirect(
                '/employe/plats',
                'Plat supprimé avec succès.'
            );

        } catch (Throwable $e) {
            $this->handleError($e);
        }
    }

    // ==========================================
    // VALIDATION DES DONNEES
    // ==========================================

    private function text(
        string $field,
        int $max = 10000,
        bool $required = true
    ): string {
        $value = $_POST[$field] ?? '';

        if (!is_string($value)) {
            throw new InvalidArgumentException(
                'Champ invalide : ' . $field
            );
        }

        $value = trim($value);

        if (
            ($required && $value === '') ||
            mb_strlen($value) > $max
        ) {
            throw new InvalidArgumentException(
                'Champ invalide : ' . $field
            );
        }

        return $value;
    }

    private function integer(
        string $field,
        int $min
    ): int {
        $value = filter_var(
            $_POST[$field] ?? null,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => $min,
                    'max_range' => 2147483647
                ]
            ]
        );

        if ($value === false) {
            throw new InvalidArgumentException(
                'Nombre invalide : ' . $field
            );
        }

        return $value;
    }

    private function price(): string
    {
        $value = $_POST['prix'] ?? '';

        if (
            !is_string($value) ||
            !preg_match(
                '/^[0-9]{1,8}(\.[0-9]{1,2})?$/D',
                $value
            )
        ) {
            throw new InvalidArgumentException(
                'Prix invalide.'
            );
        }

        return $value;
    }

    private function ids(string $field): array
    {
        $values = $_POST[$field] ?? [];

        if (!is_array($values)) {
            throw new InvalidArgumentException(
                'Sélection invalide.'
            );
        }

        $ids = [];

        foreach ($values as $value) {
            $id = filter_var(
                $value,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if ($id === false) {
                throw new InvalidArgumentException(
                    'Identifiant invalide.'
                );
            }

            $ids[] = $id;
        }

        return array_values(array_unique($ids));
    }

    private function validateMenuPlats(array $ids): void
    {
        $categories = [];

        foreach ($this->catalog->findPlats() as $plat) {
            if (in_array((int) $plat['id'], $ids, true)) {
                $categories[] = $plat['categorie'];
            }
        }

        if (count($categories) !== count($ids)) {
            throw new InvalidArgumentException(
                'Un plat sélectionné est introuvable.'
            );
        }

        foreach (['entree', 'plat', 'dessert'] as $categorie) {
            if (!in_array($categorie, $categories, true)) {
                throw new InvalidArgumentException(
                    'Le menu doit contenir au moins une entrée,
                    un plat principal et un dessert.'
                );
            }
        }
    }

    // ==========================================
    // REDIRECTIONS ET ERREURS
    // ==========================================

    private function redirect(
        string $url,
        string $message
    ): void {
        $_SESSION['success'] = $message;

        header('Location: ' . $url, true, 303);
        exit;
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
