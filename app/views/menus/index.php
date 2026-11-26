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

<main>

    <!-- EN-TETE DU CATALOGUE -->

    <section class="catalog-banner text-center">

        <div class="container">

            <p class="hero-label">
                Notre carte
            </p>

            <h1>Nos menus</h1>

            <p class="lead mb-0">
                Des saveurs pour chaque occasion,
                des menus pour toutes vos envies.
            </p>

        </div>

    </section>

    <div class="container py-5">

        <!-- FILTRES -->

        <section id="menu-filters" class="card mb-4">

            <div class="card-body">

                <h2 class="h4 mb-2">
                    Trouvez votre menu idéal
                </h2>

                <p class="text-muted mb-4">
                    Affinez votre recherche selon vos besoins.
                </p>

                <div class="row g-3">

                    <div class="col-md-4">

                        <label for="prix-min" class="form-label">
                            Prix minimum (€)
                        </label>

                        <input type="number"
                               id="prix-min"
                               class="form-control"
                               min="0"
                               step="0.01"
                               placeholder="0">

                    </div>

                    <div class="col-md-4">

                        <label for="prix-max" class="form-label">
                            Prix maximum (€)
                        </label>

                        <input type="number"
                               id="prix-max"
                               class="form-control"
                               min="0"
                               step="0.01"
                               placeholder="Sans limite">

                    </div>

                    <div class="col-md-4">

                        <label for="personnes" class="form-label">
                            Nombre de personnes
                        </label>

                        <input type="number"
                               id="personnes"
                               class="form-control"
                               min="1"
                               step="1"
                               placeholder="Ex. : 10">

                    </div>

                    <div class="col-md-6">

                        <label for="theme" class="form-label">
                            Thème
                        </label>

                        <select id="theme" class="form-select">

                            <option value="">
                                Tous les thèmes
                            </option>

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

                            <option value="">
                                Tous les régimes
                            </option>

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
                        class="btn btn-outline-secondary mt-4">

                    Réinitialiser les filtres

                </button>

            </div>

        </section>

        <!-- RESULTATS -->

        <p id="menu-count"
           class="mb-4"
           role="status"
           aria-live="polite">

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

                        <article class="card h-100">

                            <?php if (!empty($menu['image_principale'])): ?>

                                <img src="<?= $escape($menu['image_principale']) ?>"
                                     alt="<?= $escape($menu['image_alt']) ?>"
                                     class="card-img-top"
                                     loading="lazy">

                            <?php else: ?>

                                <div class="menu-placeholder">

                                    <span class="menu-placeholder-brand">
                                        Vite &amp; Gourmand
                                    </span>

                                    <span>
                                        Image à venir
                                    </span>

                                </div>

                            <?php endif; ?>

                            <div class="card-body">

                                <div class="d-flex flex-wrap gap-2 mb-3">

                                    <span class="menu-tag">

                                        <?= $escape(
                                            $menu['theme'] ?? 'Non précisé'
                                        ) ?>

                                    </span>

                                    <span class="menu-tag">

                                        <?= $escape(
                                            $menu['regime'] ?? 'Non précisé'
                                        ) ?>

                                    </span>

                                </div>

                                <h2 class="card-title h4 mb-3">

                                    <?= $escape($menu['titre']) ?>

                                </h2>

                                <p class="card-text text-muted">

                                    <?= nl2br($escape(
                                        $menu['description'] ?? ''
                                    )) ?>

                                </p>

                                <p class="small">

                                    <strong>Nombre minimum :</strong>

                                    <?= (int) $menu['nombre_personnes_min'] ?>

                                    personnes

                                </p>

                            </div>

                            <div class="card-footer bg-white border-0 px-4 pb-4">

                                <p class="small text-muted mb-0">
                                    Prix du menu
                                </p>

                                <p class="menu-price mb-3">

                                    <?= number_format(
                                        (float) $menu['prix'],
                                        2,
                                        ',',
                                        ' '
                                    ) ?> €

                                </p>

                                <a href="/menus/<?= (int) $menu['id'] ?>"
                                   class="btn btn-primary w-100"
                                   aria-label="Voir le menu <?= $escape($menu['titre']) ?>">

                                    Découvrir ce menu

                                </a>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</main>

<script src="/assets/js/menu-filters.js" defer></script>