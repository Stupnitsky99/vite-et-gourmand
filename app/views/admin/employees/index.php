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

    <title><?= e($pageTitle) ?> - Vite &amp; Gourmand</title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid px-4">

        <a class="navbar-brand" href="/admin">
            Vite &amp; Gourmand | Administration
        </a>

    </div>

</nav>

<main class="container-fluid px-4 py-5">

    <a href="/admin"
       class="btn btn-outline-secondary mb-4">
        Retour au tableau de bord
    </a>

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 mb-4">

        <h1 class="h2 fw-bold mb-0">
            Gestion des employés
        </h1>

        <a href="/admin/employes/creer"
           class="btn btn-success">
            Créer un employé
        </a>

    </div>

    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success" role="status">

            <?= e($_SESSION['success']) ?>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <div class="alert alert-info">

        La désactivation d'un compte empêche
        l'employé d'accéder à son espace.
        Ses données sont conservées.

    </div>

    <section class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h2 class="h5 mb-4">

                Liste des employés
                (<?= count($employees) ?>)

            </h2>

            <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                <table class="table table-hover align-middle">

                    <caption class="visually-hidden">
                        Liste et statut des comptes employés
                    </caption>

                    <thead class="table-dark">

                        <tr>

                            <th scope="col">ID</th>
                            <th scope="col">Nom</th>
                            <th scope="col">Prénom</th>
                            <th scope="col">Email</th>
                            <th scope="col">Date de création</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($employees as $employee): ?>

                        <?php
                        $active = (bool) $employee['actif'];
                        ?>

                        <tr>

                            <td>
                                #<?= (int) $employee['id'] ?>
                            </td>

                            <td><?= e($employee['nom']) ?></td>

                            <td><?= e($employee['prenom']) ?></td>

                            <td><?= e($employee['email']) ?></td>

                            <td>

                                <?= e(
                                    (new DateTimeImmutable(
                                        $employee['date_creation']
                                    ))->format('d/m/Y')
                                ) ?>

                            </td>

                            <td>

                                <?php if ($active): ?>

                                    <span class="badge text-bg-success">
                                        Actif
                                    </span>

                                <?php else: ?>

                                    <span class="badge text-bg-secondary">
                                        Désactivé
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <form
                                    method="POST"
                                    action="/admin/employes/<?= (int) $employee['id'] ?>/statut"
                                    onsubmit="return confirm(
                                        'Confirmer cette modification du compte ?'
                                    );"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($csrfToken) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="actif"
                                        value="<?= $active ? '0' : '1' ?>"
                                    >

                                    <?php if ($active): ?>

                                        <button
                                            type="submit"
                                            class="btn btn-outline-danger btn-sm"
                                        >
                                            Désactiver
                                        </button>

                                    <?php else: ?>

                                        <button
                                            type="submit"
                                            class="btn btn-outline-success btn-sm"
                                        >
                                            Réactiver
                                        </button>

                                    <?php endif; ?>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$employees): ?>

                        <tr>

                            <td colspan="7"
                                class="text-center py-4">

                                Aucun employé enregistré.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>