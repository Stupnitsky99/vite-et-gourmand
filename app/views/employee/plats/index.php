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

$categories = [
    'entree' => 'Entrée',
    'plat' => 'Plat principal',
    'dessert' => 'Dessert'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Vite & Gourmand</title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">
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

        <a href="/employe" class="btn btn-outline-primary">
            Commandes
        </a>

        <a href="/employe/menus" class="btn btn-outline-primary">
            Gestion des menus
        </a>

        <a href="/employe/plats" class="btn btn-primary">
            Gestion des plats
        </a>

    </div>

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h1 class="h2 fw-bold mb-0">
            Gestion des plats
        </h1>

        <a href="/employe/plats/creer"
           class="btn btn-success">
            + Créer un plat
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
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Description</th>
                            <th>Allergènes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($plats as $plat): ?>

                        <tr>

                            <td><?= (int) $plat['id'] ?></td>

                            <td>
                                <strong><?= e($plat['nom']) ?></strong>
                            </td>

                            <td>
                                <?= e(
                                    $categories[$plat['categorie']]
                                    ?? $plat['categorie']
                                ) ?>
                            </td>

                            <td><?= e($plat['description']) ?></td>

                            <td>

                                <?php if (!empty($plat['allergenes'])): ?>

                                    <?= e($plat['allergenes']) ?>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Non renseignés
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-2">

                                    <a
                                        href="/employe/plats/<?= (int) $plat['id'] ?>/modifier"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        method="POST"
                                        action="/employe/plats/<?= (int) $plat['id'] ?>/supprimer"
                                        onsubmit="return confirm('Supprimer définitivement ce plat ?');"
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

                    <?php if (!$plats): ?>

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Aucun plat enregistré.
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
