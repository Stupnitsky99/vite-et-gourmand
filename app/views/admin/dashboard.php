<?php

declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$cards = [
    'employes_actifs' => 'Employés actifs',
    'employes_inactifs' => 'Employés désactivés',
    'clients' => 'Clients inscrits',
    'menus' => 'Menus disponibles au catalogue'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?></title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark"
     aria-label="Navigation espace administrateur">

    <div class="container-fluid px-4 gap-3">

        <a class="navbar-brand" href="/admin">
            Vite &amp; Gourmand | Administration
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2">

            <a href="/" class="btn btn-outline-light">
                Retour à l'accueil
            </a>

            <form action="/logout" method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']) ?>">

                <button type="submit"
                        class="btn btn-outline-light">
                    Déconnexion
                </button>

            </form>

        </div>

    </div>

</nav>

<main class="container-fluid px-4 py-5">

    <h1 class="h2 fw-bold">
        Tableau de bord administrateur
    </h1>

    <p class="text-muted mb-4">
        Bienvenue <?= e($_SESSION['user_prenom'] ?? '') ?>
    </p>

    <!-- Navigation -->

    <div class="d-flex flex-wrap gap-2 mb-5">

        <a href="/admin"
           class="btn btn-primary">
            Tableau de bord
        </a>

        <a href="/admin/employes"
           class="btn btn-outline-primary">
            Gestion des employés
        </a>

        <a href="/admin/employes/creer"
           class="btn btn-success">
            Créer un employé
        </a>


    </div>

    <!-- Indicateurs -->

    <section class="row g-4 mb-5"
             aria-label="Indicateurs de gestion">

        <?php foreach ($cards as $key => $label): ?>

            <div class="col-sm-6 col-xl-3">

                <article class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h2 class="h6 text-muted">
                            <?= e($label) ?>
                        </h2>

                        <p class="display-5 fw-bold mb-0">
                            <?= (int) ($statistics[$key] ?? 0) ?>
                        </p>

                    </div>

                </article>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- Gestion des employés -->

    <section class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h2 class="h4 fw-bold">
                Gestion des employés
            </h2>

            <p class="text-muted">
                Créez les comptes de vos collaborateurs
                et gérez leurs autorisations d'accès.
            </p>

            <div class="d-flex flex-wrap gap-2">

                <a href="/admin/employes"
                   class="btn btn-primary">
                    Consulter les employés
                </a>

                <a href="/admin/employes/creer"
                   class="btn btn-outline-success">
                    Ajouter un employé
                </a>

            </div>

        </div>

    </section>

    <!-- Futur espace MongoDB -->

    <section class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h2 class="h4 fw-bold">
                Statistiques commerciales
            </h2>

            <p class="text-muted">
                Analyse des commandes, des menus
                et du chiffre d'affaires.
            </p>

            <a href="/employe" class="btn btn-primary m-2">
    Gestion des commandes et du catalogue
</a>

<a href="/admin/statistiques"
                class="btn btn-success">

                    Consulter les statistiques

                </a>

        </div>

    </section>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>