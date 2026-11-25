<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Management.php';

class HomeController
{
    public function index(): void
    {
        $pageTitle = 'Accueil - Vite & Gourmand';

        $reviewModel = new Review();
        $managementModel = new Management();

        // Récupérer les avis validés.
        $avis = $reviewModel->findPublished();

        // Récupérer les horaires d'ouverture.
        $horaires = $managementModel->findHoraires();

        $jours = Management::JOURS;

        // Calculer la moyenne des notes publiées.
        $nombreAvis = count($avis);

        $noteMoyenne = $nombreAvis > 0
            ? array_sum(array_column($avis, 'note')) / $nombreAvis
            : 0;

        // Capturer le contenu HTML.
        ob_start();

        require __DIR__ . '/../views/home/index.php';

        $content = ob_get_clean();

        // Charger le layout principal.
        require __DIR__ . '/../views/layouts/main.php';
    }
}