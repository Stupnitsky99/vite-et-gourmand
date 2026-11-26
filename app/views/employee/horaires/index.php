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

<main class="container py-5">

    <a href="/employe"
       class="btn btn-outline-secondary mb-4">
        Retour au tableau de bord
    </a>

    <h1 class="h2 fw-bold mb-4">
        Gestion des horaires
    </h1>

    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success" role="alert">
            <?= e($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <form method="POST" action="/employe/horaires">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($csrfToken) ?>"
        >

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                    <table class="table align-middle"><caption class="visually-hidden">Modification des horaires hebdomadaires</caption>

                        <thead class="table-dark">
                            <tr>
                                <th scope="col">Jour</th>
                                <th scope="col">Ouverture</th>
                                <th scope="col">Fermeture</th>
                                <th scope="col">Jour fermé</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($jours as $jour): ?>

                            <?php
                            $horaire = $horaires[$jour] ?? [];
                            ?>

                            <tr class="horaire-row">

                                <th scope="row">
                                    <?= e(ucfirst($jour)) ?>
                                </th>

                                <td>

                                    <input
                                        type="time"
                                        class="form-control horaire-input"
                                        name="horaires[<?= e($jour) ?>][ouverture]"
                                        aria-label="Ouverture <?= e($jour) ?>"
                                        value="<?= e(substr(
                                            $horaire['heure_ouverture'] ?? '',
                                            0,
                                            5
                                        )) ?>"
                                    >

                                </td>

                                <td>

                                    <input
                                        type="time"
                                        class="form-control horaire-input"
                                        name="horaires[<?= e($jour) ?>][fermeture]"
                                        aria-label="Fermeture <?= e($jour) ?>"
                                        value="<?= e(substr(
                                            $horaire['heure_fermeture'] ?? '',
                                            0,
                                            5
                                        )) ?>"
                                    >

                                </td>

                                <td>

                                    <div class="form-check form-switch">

                                        <input
                                            type="checkbox"
                                            class="form-check-input ferme-input"
                                            name="horaires[<?= e($jour) ?>][ferme]"
                                            aria-label="Fermé le <?= e($jour) ?>"
                                            value="1"
                                            <?= !empty($horaire['ferme'])
                                                ? 'checked' : '' ?>
                                        >

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <button type="submit" class="btn btn-success">
            Enregistrer les horaires
        </button>

    </form>

</main>

<script>

document.querySelectorAll('.horaire-row').forEach(row => {

    const checkbox = row.querySelector('.ferme-input');
    const inputs = row.querySelectorAll('.horaire-input');

    function updateInputs() {
        inputs.forEach(input => {
            input.disabled = checkbox.checked;
            input.required = !checkbox.checked;
        });
    }

    checkbox.addEventListener('change', updateInputs);

    updateInputs();
});

</script>

</body>
</html>
