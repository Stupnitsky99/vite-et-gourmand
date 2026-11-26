<?php

declare(strict_types=1);

class LegalController
{
    // Afficher les mentions légales.
    public function mentionsLegales(): void
    {
        $pageTitle = 'Mentions légales - Vite & Gourmand';

        ob_start();

        require __DIR__ . '/../views/legal/mentions-legales.php';

        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }

    // Afficher les conditions générales de vente.
    public function cgv(): void
    {
        $pageTitle = 'Conditions générales de vente - Vite & Gourmand';

        ob_start();

        require __DIR__ . '/../views/legal/cgv.php';

        $content = ob_get_clean();

        require __DIR__ . '/../views/layouts/main.php';
    }
}