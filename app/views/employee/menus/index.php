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

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Vite & Gourmand</title>

    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid px-4">

        <a class="navbar-brand" href="/employe">
            Vite & Gourmand | Employé
        </a>

    </div>

</nav>

<main class="container-fluid px-4 py-5">

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="/employe"
           class="btn btn-outline-primary">
            Commandes
        </a>

        <a href="/employe/menus"
           class="btn btn-primary">
            Gestion des menus
        </a>

        <a href="/employe/plats"
           class="btn btn-outline-primary">
            Gestion des plats
        </a>

        <a href="/employe/horaires"
           class="btn btn-outline-primary">
            Gestion des horaires
        </a>

        <a href="/employe/avis"
           class="btn btn-outline-primary">
            Gestion des avis
        </a>

    </div>

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h1 class="h2 fw-bold mb-0">
            Gestion des menus
        </h1>

        <a href="/employe/menus/creer"
           class="btn btn-success">
            + Créer un menu
        </a>

    </div>

    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success" role="alert">
            <?= e($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Thème</th>
                            <th>Régime</th>
                            <th>Personnes min.</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($menus as $menu): ?>

                        <tr>

                            <td>
                                <?= (int) $menu['id'] ?>
                            </td>

                            <td>

                                <strong>
                                    <?= e($menu['titre']) ?>
                                </strong>

                            </td>

                            <td>
                                <?= e($menu['theme']) ?>
                            </td>

                            <td>
                                <?= e($menu['regime']) ?>
                            </td>

                            <td>
                                <?= (int) $menu['nombre_personnes_min'] ?>
                            </td>

                            <td>

                                <?= number_format(
                                    (float) $menu['prix'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> €

                            </td>

                            <td>

                                <?php if ($menu['stock_disponible'] > 0): ?>

                                    <span class="badge text-bg-success">
                                        <?= (int) $menu['stock_disponible'] ?>
                                    </span>

                                <?php else: ?>

                                    <span class="badge text-bg-danger">
                                        Épuisé
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a
                                        href="/employe/menus/<?= (int) $menu['id'] ?>/modifier"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Modifier
                                    </a>

                                    <a
                                        href="/employe/menus/<?= (int) $menu['id'] ?>/images"
                                        class="btn btn-outline-primary btn-sm"
                                    >
                                        Images
                                    </a>

                                    <form
                                        method="POST"
                                        action="/employe/menus/<?= (int) $menu['id'] ?>/supprimer"
                                        onsubmit="return confirm('Supprimer définitivement ce menu ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($csrfToken) ?>"
                                        >

                                        <button class="btn btn-danger btn-sm">
                                            Supprimer
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$menus): ?>

                        <tr>

                            <td colspan="8"
                                class="text-center py-4">
                                Aucun menu enregistré.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
