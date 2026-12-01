<?php

require_once __DIR__ . '/../../models/Management.php';

$footerHoraires = [];

try {
    $footerHoraires = (new Management())->findHoraires();
} catch (Throwable $exception) {
    error_log($exception->getMessage());
}

$accountUrl = match ($_SESSION['user_role'] ?? '') {
    'administrateur' => '/admin',
    'employe' => '/employe',
    default => '/mon-compte'
};

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
) ?: '/';

$escapeLayout = static fn ($value): string =>
    htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#234d3c">

    <title><?= $escapeLayout(
        $pageTitle ?? 'Vite & Gourmand'
    ) ?></title>

    <!-- Bootstrap 5 local -->

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Charte graphique -->

    <link href="/assets/css/style.css"
          rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100">

    <a href="#contenu-principal" class="skip-link">
        Aller au contenu principal
    </a>

    <!-- EN-TETE -->

    <header>

        <nav class="navbar navbar-expand-lg navbar-dark"
             aria-label="Navigation principale">

            <div class="container">

                <a class="navbar-brand" href="/">
                    Vite &amp; Gourmand
                </a>

                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#mainNavigation"
                        aria-controls="mainNavigation"
                        aria-expanded="false"
                        aria-label="Afficher ou masquer la navigation">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse"
                     id="mainNavigation">

                    <ul class="navbar-nav ms-auto align-items-lg-center">

                        <li class="nav-item">

                            <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>"
                               href="/"
                               <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>>

                                Accueil

                            </a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link <?= str_starts_with($currentPath, '/menus') ? 'active' : '' ?>"
                               href="/menus"
                               <?= $currentPath === '/menus' ? 'aria-current="page"' : '' ?>>

                                Nos menus

                            </a>

                        </li>

                        <li class="nav-item">

                            <a class="nav-link <?= $currentPath === '/contact' ? 'active' : '' ?>"
                               href="/contact"
                               <?= $currentPath === '/contact' ? 'aria-current="page"' : '' ?>>

                                Contact

                            </a>

                        </li>

                        <?php if (empty($_SESSION['user_id'])): ?>

                            <li class="nav-item">

                                <a class="btn btn-outline-light ms-lg-3 mt-2 mt-lg-0"
                                   href="/connexion">

                                    Connexion

                                </a>

                            </li>

                        <?php else: ?>

                            <li class="nav-item">

                                <a class="nav-link"
                                   href="<?= $escapeLayout($accountUrl) ?>">

                                    Mon espace

                                </a>

                            </li>

                            <li class="nav-item">

                                <form action="/logout" method="POST">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= $escapeLayout(
                                               $_SESSION['csrf_token'] ?? ''
                                           ) ?>">

                                    <button type="submit"
                                            class="btn btn-outline-light ms-lg-3 mt-2 mt-lg-0">

                                        Déconnexion

                                    </button>

                                </form>

                            </li>

                        <?php endif; ?>

                    </ul>

                </div>

            </div>

        </nav>

    </header>

    <!-- CONTENU PRINCIPAL -->

    <div id="contenu-principal"
         class="flex-grow-1"
         tabindex="-1">

        <?= $content ?>

    </div>

    <!-- PIED DE PAGE -->

    <footer class="text-white py-5 mt-auto">

        <div class="container">

            <div class="row g-5">

                <!-- PRESENTATION -->

                <div class="col-md-4">

                    <h2 class="h4 mb-3">
                        Vite &amp; Gourmand
                    </h2>

                    <p>
                        Votre traiteur à Bordeaux depuis 25 ans.
                        Des menus pour tous vos événements.
                    </p>

                    <address>

                        25 Rue Charles Domercq<br>
                        33800 Bordeaux

                    </address>

                    <a href="/contact">
                        Nous contacter
                    </a>

                </div>

                <!-- HORAIRES -->

                <div class="col-md-4">

                    <h2 class="h5 mb-3">
                        Horaires d'ouverture
                    </h2>

                    <dl class="small mb-0">

                        <?php foreach (Management::JOURS as $footerJour): ?>

                            <?php
                            $footerHoraire =
                                $footerHoraires[$footerJour] ?? null;
                            ?>

                            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">

                                <dt class="fw-normal">

                                    <?= $escapeLayout(
                                        ucfirst($footerJour)
                                    ) ?>

                                </dt>

                                <dd class="mb-0">

                                    <?php if (!$footerHoraire): ?>

                                        Non renseigné

                                    <?php elseif ((bool) $footerHoraire['ferme']): ?>

                                        Fermé

                                    <?php else: ?>

                                        <?= $escapeLayout(substr(
                                            (string) $footerHoraire['heure_ouverture'],
                                            0,
                                            5
                                        )) ?>

                                        -

                                        <?= $escapeLayout(substr(
                                            (string) $footerHoraire['heure_fermeture'],
                                            0,
                                            5
                                        )) ?>

                                    <?php endif; ?>

                                </dd>

                            </div>

                        <?php endforeach; ?>

                    </dl>

                </div>

                <!-- LIENS UTILES -->

                <div class="col-md-4">

                    <h2 class="h5 mb-3">
                        Informations utiles
                    </h2>

                    <nav aria-label="Navigation de pied de page">

                        <ul class="list-unstyled">

                            <li class="mb-2">

                                <a href="/">
                                    Accueil
                                </a>

                            </li>

                            <li class="mb-2">

                                <a href="/menus">
                                    Nos menus
                                </a>

                            </li>

                            <li class="mb-2">

                                <a href="/contact">
                                    Contact
                                </a>

                            </li>

                            <li class="mb-2">

                                <a href="/mentions-legales">
                                    Mentions légales
                                </a>

                            </li>

                            <li class="mb-2">

                                <a href="/cgv">
                                    Conditions générales de vente
                                </a>

                            </li>

                        </ul>

                    </nav>

                </div>

            </div>

            <hr class="my-4">

            <p class="text-center small mb-0">

                &copy; <?= date('Y') ?> Vite &amp; Gourmand.
                Tous droits réservés.

            </p>

        </div>

    </footer>

    <!-- Bootstrap 5 JavaScript local -->

    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>