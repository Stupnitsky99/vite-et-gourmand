<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars(
            $pageTitle ?? 'Vite & Gourmand',
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </title>

    <!-- Bootstrap 5 local -->
    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand" href="/">
                Vite &amp; Gourmand
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavigation"
                aria-controls="mainNavigation"
                aria-expanded="false"
                aria-label="Afficher la navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse"
                 id="mainNavigation">

                <ul class="navbar-nav ms-auto">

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

                    <li class="nav-item">
                        <a class="nav-link" href="/connexion">
                            Connexion
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Contenu de la page -->
    <div class="flex-grow-1">
        <?= $content ?>
    </div>

    <!-- Pied de page -->
    <footer class="bg-dark text-white text-center py-4 mt-5">

        <div class="container">

            <p class="mb-2">
                &copy; <?= date('Y') ?> Vite &amp; Gourmand
            </p>

            <nav aria-label="Navigation de pied de page"
                 class="d-flex flex-wrap justify-content-center gap-3">

                <a href="/mentions-legales"
                   class="text-white">
                    Mentions légales
                </a>

                <a href="/cgv"
                   class="text-white">
                    Conditions générales de vente
                </a>

                <a href="/contact"
                   class="text-white">
                    Contact
                </a>

            </nav>

        </div>

    </footer>

    <!-- Bootstrap 5 JavaScript local -->
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>