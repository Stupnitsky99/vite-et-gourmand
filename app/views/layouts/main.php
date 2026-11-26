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

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars(
        $pageTitle ?? 'Vite & Gourmand',
        ENT_QUOTES,
        'UTF-8'
    ) ?></title>

    <!-- Bootstrap 5 local -->
    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVIGATION -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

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
                    aria-label="Afficher la navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="mainNavigation">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/menus">
                            Nos menus
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">
                            Contact
                        </a>
                    </li>

                    <?php if (empty($_SESSION['user_id'])): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="/connexion">
                                Connexion
                            </a>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= $accountUrl ?>">
                                Mon espace
                            </a>
                        </li>

                        <li class="nav-item">

                            <form action="/logout" method="POST">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= htmlspecialchars(
                                           $_SESSION['csrf_token'] ?? '',
                                           ENT_QUOTES,
                                           'UTF-8'
                                       ) ?>">

                                <button type="submit"
                                        class="btn btn-outline-light ms-lg-3">
                                    Déconnexion
                                </button>

                            </form>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>

    <!-- CONTENU DE LA PAGE -->

    <div class="flex-grow-1">

        <?= $content ?>

    </div>

    <!-- PIED DE PAGE -->

    <footer class="bg-dark text-white py-5 mt-auto">

        <div class="container">

            <div class="row g-4">

                <!-- PRESENTATION -->

                <div class="col-md-4">

                    <h2 class="h5 fw-bold">
                        Vite &amp; Gourmand
                    </h2>

                    <p>Votre traiteur à Bordeaux.</p>

                    <address>
                        25 Rue Charles Domercq<br>
                        33800 Bordeaux
                    </address>

                    <a href="/contact" class="text-white">
                        Nous contacter
                    </a>

                </div>

                <!-- HORAIRES -->

                <div class="col-md-4">

                    <h2 class="h5 fw-bold">
                        Horaires d'ouverture
                    </h2>

                    <dl class="small mb-0">

                        <?php foreach (Management::JOURS as $footerJour): ?>

                            <?php
                            $footerHoraire =
                                $footerHoraires[$footerJour] ?? null;
                            ?>

                            <div class="d-flex justify-content-between gap-3 mb-2">

                                <dt class="fw-normal">
                                    <?= ucfirst($footerJour) ?>
                                </dt>

                                <dd class="mb-0">

                                    <?php if (!$footerHoraire): ?>

                                        Non renseigné

                                    <?php elseif ((bool) $footerHoraire['ferme']): ?>

                                        Fermé

                                    <?php else: ?>

                                        <?= htmlspecialchars(substr(
                                            (string) $footerHoraire['heure_ouverture'],
                                            0,
                                            5
                                        )) ?>

                                        -

                                        <?= htmlspecialchars(substr(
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

                    <h2 class="h5 fw-bold">
                        Informations utiles
                    </h2>

                    <nav aria-label="Navigation de pied de page">

                        <ul class="list-unstyled">

                            <li class="mb-2">
                                <a href="/menus" class="text-white">
                                    Nos menus
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="/contact" class="text-white">
                                    Contact
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="/mentions-legales"
                                   class="text-white">
                                    Mentions légales
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="/cgv" class="text-white">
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