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

$action = $plat
    ? '/employe/plats/' . (int) $plat['id'] . '/modifier'
    : '/employe/plats/creer';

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

<main class="container py-5">

    <a href="/employe/plats"
       class="btn btn-outline-secondary mb-4">
        Retour aux plats
    </a>

    <h1 class="h2 fw-bold mb-4">
        <?= e($pageTitle) ?>
    </h1>

    <form method="POST" action="<?= e($action) ?>">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($csrfToken) ?>"
        >

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <h2 class="h5 mb-4">
                    Informations du plat
                </h2>

                <div class="mb-3">

                    <label for="nom" class="form-label">
                        Nom du plat *
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        class="form-control"
                        maxlength="150"
                        value="<?= e($plat['nom'] ?? '') ?>"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label for="categorie" class="form-label">
                        Catégorie *
                    </label>

                    <select
                        id="categorie"
                        name="categorie"
                        class="form-select"
                        required
                    >

                        <option value="">Sélectionner</option>

                        <?php foreach ($categories as $key => $label): ?>

                            <option
                                value="<?= e($key) ?>"
                                <?= ($plat['categorie'] ?? '') === $key
                                    ? 'selected' : '' ?>
                            >
                                <?= e($label) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label for="description" class="form-label">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="4"
                        maxlength="10000"
                    ><?= e($plat['description'] ?? '') ?></textarea>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <fieldset>

                    <legend class="h5">
                        Allergènes
                    </legend>

                    <p class="text-muted">
                        Sélectionnez les allergènes présents dans ce plat.
                    </p>

                    <div class="row g-3">

                        <?php foreach ($allergenes as $allergene): ?>

                            <div class="col-md-4 col-sm-6">

                                <div class="form-check">

                                    <input
                                        type="checkbox"
                                        name="allergenes[]"
                                        class="form-check-input"
                                        id="allergene_<?= (int) $allergene['id'] ?>"
                                        value="<?= (int) $allergene['id'] ?>"
                                        <?= in_array(
                                            (int) $allergene['id'],
                                            $selectedAllergenes,
                                            true
                                        ) ? 'checked' : '' ?>
                                    >

                                    <label
                                        class="form-check-label"
                                        for="allergene_<?= (int) $allergene['id'] ?>"
                                    >
                                        <?= e($allergene['nom']) ?>
                                    </label>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </fieldset>

            </div>

        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-success">
                Enregistrer le plat
            </button>

            <a href="/employe/plats"
               class="btn btn-outline-secondary">
                Annuler
            </a>

        </div>

    </form>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
