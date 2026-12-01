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

$action = $menu
    ? '/employe/menus/' . (int) $menu['id'] . '/modifier'
    : '/employe/menus/creer';

$categories = [
    'entree' => 'Entrées',
    'plat' => 'Plats principaux',
    'dessert' => 'Desserts'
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

    <a href="/employe/menus"
       class="btn btn-outline-secondary mb-4">
        Retour aux menus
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
                    Informations générales
                </h2>

                <div class="row g-3">

                    <div class="col-12">

                        <label for="titre" class="form-label">
                            Titre du menu *
                        </label>

                        <input
                            type="text"
                            id="titre"
                            name="titre"
                            class="form-control"
                            maxlength="150"
                            value="<?= e($menu['titre'] ?? '') ?>"
                            required
                        >

                    </div>

                    <div class="col-12">

                        <label for="description" class="form-label">
                            Description *
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            class="form-control"
                            rows="4"
                            maxlength="10000"
                            required
                        ><?= e($menu['description'] ?? '') ?></textarea>

                    </div>

                    <div class="col-md-6">

                        <label for="theme_id" class="form-label">
                            Thème *
                        </label>

                        <select
                            id="theme_id"
                            name="theme_id"
                            class="form-select"
                            required
                        >

                            <option value="">Sélectionner</option>

                            <?php foreach ($themes as $theme): ?>

                                <option
                                    value="<?= (int) $theme['id'] ?>"
                                    <?= (int) ($menu['theme_id'] ?? 0)
                                        === (int) $theme['id']
                                        ? 'selected' : '' ?>
                                >
                                    <?= e($theme['libelle']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label for="regime_id" class="form-label">
                            Régime alimentaire *
                        </label>

                        <select
                            id="regime_id"
                            name="regime_id"
                            class="form-select"
                            required
                        >

                            <option value="">Sélectionner</option>

                            <?php foreach ($regimes as $regime): ?>

                                <option
                                    value="<?= (int) $regime['id'] ?>"
                                    <?= (int) ($menu['regime_id'] ?? 0)
                                        === (int) $regime['id']
                                        ? 'selected' : '' ?>
                                >
                                    <?= e($regime['libelle']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4">

                        <label for="nombre_personnes_min"
                               class="form-label">
                            Nombre minimum de personnes *
                        </label>

                        <input
                            type="number"
                            id="nombre_personnes_min"
                            name="nombre_personnes_min"
                            class="form-control"
                            min="1"
                            value="<?= e($menu['nombre_personnes_min'] ?? 1) ?>"
                            required
                        >

                    </div>

                    <div class="col-md-4">

                        <label for="prix" class="form-label">
                            Prix du menu (€) *
                        </label>

                        <input
                            type="number"
                            id="prix"
                            name="prix"
                            class="form-control"
                            min="0"
                            max="99999999.99"
                            step="0.01"
                            value="<?= e($menu['prix'] ?? '') ?>"
                            required
                        >

                    </div>

                    <div class="col-md-4">

                        <label for="stock_disponible"
                               class="form-label">
                            Stock disponible *
                        </label>

                        <input
                            type="number"
                            id="stock_disponible"
                            name="stock_disponible"
                            class="form-control"
                            min="0"
                            value="<?= e($menu['stock_disponible'] ?? 0) ?>"
                            required
                        >

                    </div>

                    <div class="col-12">

                        <label for="conditions" class="form-label">
                            Conditions de commande *
                        </label>

                        <textarea
                            id="conditions"
                            name="conditions"
                            class="form-control"
                            rows="4"
                            maxlength="10000"
                            required
                        ><?= e($menu['conditions'] ?? '') ?></textarea>

                    </div>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body p-4">

                <h2 class="h5">
                    Composition du menu
                </h2>

                <p class="text-muted">
                    Sélectionnez au moins une entrée,
                    un plat principal et un dessert.
                </p>

                <div class="row g-4">

                    <?php foreach ($categories as $key => $label): ?>

                        <fieldset class="col-md-4">

                            <legend class="h6">
                                <?= e($label) ?>
                            </legend>

                            <?php foreach ($plats as $plat): ?>

                                <?php if ($plat['categorie'] === $key): ?>

                                    <div class="form-check mb-3">

                                        <input
                                            type="checkbox"
                                            name="plats[]"
                                            class="form-check-input"
                                            id="plat_<?= (int) $plat['id'] ?>"
                                            value="<?= (int) $plat['id'] ?>"
                                            <?= in_array(
                                                (int) $plat['id'],
                                                $selectedPlats,
                                                true
                                            ) ? 'checked' : '' ?>
                                        >

                                        <label
                                            class="form-check-label"
                                            for="plat_<?= (int) $plat['id'] ?>"
                                        >

                                            <?= e($plat['nom']) ?>

                                            <?php if (!empty($plat['allergenes'])): ?>

                                                <span class="d-block small text-muted">
                                                    Allergènes :
                                                    <?= e($plat['allergenes']) ?>
                                                </span>

                                            <?php endif; ?>

                                        </label>

                                    </div>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </fieldset>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-success">
                Enregistrer le menu
            </button>

            <a href="/employe/menus"
               class="btn btn-outline-secondary">
                Annuler
            </a>

        </div>

    </form>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
