<?php

declare(strict_types=1);

class HomeController
{
    public function index(): void
    {
        $pageTitle = 'Accueil - Vite & Gourmand';

        // Démarrer la capture du contenu HTML
        ob_start();

        // Charger la vue d'accueil
        require __DIR__ . '/../views/home/index.php';

        // Récupérer le contenu HTML généré
        $content = ob_get_clean();

        // Charger le layout principal
        require __DIR__ . '/../views/layouts/main.php';
    }
}
