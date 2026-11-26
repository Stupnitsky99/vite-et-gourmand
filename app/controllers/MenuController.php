<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Menu.php';

class MenuController
{
    private Menu $menuModel;

    public function __construct()
    {
        $this->menuModel = new Menu();
    }

    // Afficher la liste des menus.
    public function index(): void
    {
        $menus = $this->menuModel->findAll();

        $pageTitle = 'Nos menus - Vite & Gourmand';

        // Capturer le contenu HTML.
        ob_start();

        require __DIR__ . '/../views/menus/index.php';

        $content = ob_get_clean();

        // Charger le layout principal.
        require __DIR__ . '/../views/layouts/main.php';
    }

    // Afficher les détails d'un menu.
    public function show(int $id): void
    {
        // Récupérer le menu depuis MariaDB.
        $menu = $this->menuModel->findById($id);

        // Vérifier que le menu existe.
        if ($menu === null) {
            http_response_code(404);
            echo 'Menu introuvable.';
            return;
        }

        // Récupérer les plats associés au menu.
        $plats = $this->menuModel->findPlatsByMenuId($id);

        // Organiser les plats par catégorie.
        $platsParCategorie = [
            'entree' => [],
            'plat' => [],
            'dessert' => [],
        ];

        foreach ($plats as $plat) {
            $categorie = $plat['categorie'];

            if (isset($platsParCategorie[$categorie])) {
                $platsParCategorie[$categorie][] = $plat;
            }
        }

        // Définir le titre de la page.
        $pageTitle = $menu['titre'] . ' - Vite & Gourmand';

        // Capturer le contenu HTML.
        ob_start();

        require __DIR__ . '/../views/menus/show.php';

        $content = ob_get_clean();

        // Charger le layout principal.
        require __DIR__ . '/../views/layouts/main.php';
    }
}