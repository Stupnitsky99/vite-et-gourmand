<?php

declare(strict_types=1);

$pageTitle = 'Nos menus - Vite & Gourmand';

$escape = static fn ($value): string =>
    htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

?>

<main class="container py-5">

    <h1 class="text-center mb-4">
        Nos menus
    </h1>

    <p class="text-center text-muted mb-5">
        Découvrez nos menus pour vos événements et repas.
    </p>

    <section id="menu-filters" class="card shadow-sm mb-4">

    <div class="card-body">

        <h2 class="h5 mb-3">Filtrer les menus</h2>

        <div class="row g-3">

            <div class="col-md-4">
                <label for="prix-min" class="form-label">
                    Prix minimum (€)
                </label>
                <input type="number" id="prix-min"
                       class="form-control" min="0" step="0.01">
            </div>

            <div class="col-md-4">
                <label for="prix-max" class="form-label">
                    Prix maximum (€)
                </label>
                <input type="number" id="prix-max"
                       class="form-control" min="0" step="0.01">
            </div>

            <div class="col-md-4">
                <label for="personnes" class="form-label">
                    Nombre de personnes
                </label>
                <input type="number" id="personnes"
                       class="form-control" min="1" step="1">
            </div>

            <div class="col-md-6">
                <label for="theme" class="form-label">
                    Thème
                </label>

                <select id="theme" class="form-select">

                    <option value="">Tous les thèmes</option>

                    <?php foreach (array_unique(array_column($menus, 'theme')) as $theme): ?>

                        <option value="<?= $escape($theme) ?>">
                            <?= $escape($theme) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-6">
                <label for="regime" class="form-label">
                    Régime alimentaire
                </label>

                <select id="regime" class="form-select">

                    <option value="">Tous les régimes</option>

                    <?php foreach (array_unique(array_column($menus, 'regime')) as $regime): ?>

                        <option value="<?= $escape($regime) ?>">
                            <?= $escape($regime) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

        </div>

        <button type="button"
                id="reset-filters"
                class="btn btn-outline-secondary mt-3">
            Réinitialiser les filtres
        </button>

    </div>

</section>

<p id="menu-count" role="status" aria-live="polite">
    <?= count($menus) ?> menu(s) disponible(s)
</p>

<div id="no-menu-result"
     class="alert alert-info d-none">
    Aucun menu ne correspond à vos critères.
</div>

<?php if (empty($menus)): ?>

        <div class="alert alert-info text-center">
            Aucun menu disponible pour le moment.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($menus as $menu): ?>

                <div class="col-md-6 col-lg-4 menu-item"
     data-prix="<?= $escape($menu['prix']) ?>"
     data-theme="<?= $escape($menu['theme']) ?>"
     data-regime="<?= $escape($menu['regime']) ?>"
     data-personnes="<?= (int) $menu['nombre_personnes_min'] ?>">

                    <article class="card h-100 shadow-sm">

                        <?php if (!empty($menu['image_principale'])): ?>

                            <img
                                src="<?= $escape($menu['image_principale']) ?>"
                                alt="<?= $escape($menu['image_alt']) ?>"
                                class="card-img-top"
                                style="height: 230px; object-fit: cover;"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div
                                class="bg-light d-flex align-items-center
                                       justify-content-center text-muted"
                                style="height: 230px;"
                            >
                                Image à venir
                            </div>

                        <?php endif; ?>

                        <div class="card-body">

                            <h2 class="card-title h5">
                                <?= $escape($menu['titre']) ?>
                            </h2>

                            <p class="card-text">

                                <?= nl2br($escape(
                                    $menu['description'] ?? ''
                                )) ?>

                            </p>

                            <p>
                                <strong>Thème :</strong>
                                <?= $escape(
                                    $menu['theme'] ?? 'Non précisé'
                                ) ?>
                            </p>

                            <p>
                                <strong>Régime :</strong>
                                <?= $escape(
                                    $menu['regime'] ?? 'Non précisé'
                                ) ?>
                            </p>

                            <p>
                                <strong>À partir de :</strong>

                                <?= (int) $menu['nombre_personnes_min'] ?>

                                personnes
                            </p>

                            <p class="fw-bold fs-5">

                                <?= number_format(
                                    (float) $menu['prix'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> €

                            </p>

                        </div>

                        <div class="card-footer bg-white border-0 pb-3">

                            <a
                                href="/menus/<?= (int) $menu['id'] ?>"
                                class="btn btn-primary w-100"
                            >
                                Voir le menu
                            </a>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<script src="/assets/js/menu-filters.js" defer></script>
