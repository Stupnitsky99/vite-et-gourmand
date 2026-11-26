<?php

declare(strict_types=1);

$escape = static fn ($value): string =>
    htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

$categories = [
    'entree' => 'Entrées',
    'plat' => 'Plats principaux',
    'dessert' => 'Desserts'
];

$menuId = (int) $menu['id'];

$stockDisponible = (int) $menu['stock_disponible'];

$images = $menu['images'] ?? [];

?>

<main class="container py-5">

    <!-- FIL D'ARIANE -->

    <nav aria-label="Fil d'Ariane" class="mb-4">

        <ol class="breadcrumb">

            <li class="breadcrumb-item">

                <a href="/">Accueil</a>

            </li>

            <li class="breadcrumb-item">

                <a href="/menus">Nos menus</a>

            </li>

            <li class="breadcrumb-item active"
                aria-current="page">

                <?= $escape($menu['titre']) ?>

            </li>

        </ol>

    </nav>

    <!-- PRESENTATION DU MENU -->

    <div class="mb-4">

        <p class="section-label mb-2">
            Découvrez notre carte
        </p>

        <h1 class="mb-3">

            <?= $escape($menu['titre']) ?>

        </h1>

        <div class="d-flex flex-wrap gap-2">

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

    </div>

    <div class="row g-5">

        <!-- COLONNE PRINCIPALE -->

        <div class="col-lg-8">

            <!-- GALERIE -->

            <?php if (!empty($images)): ?>

                <div id="menuCarousel"
                     class="carousel slide mb-4"
                     aria-label="Galerie des images du menu">

                    <div class="carousel-inner">

                        <?php foreach ($images as $index => $image): ?>

                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                                <img src="<?= $escape($image['chemin']) ?>"
                                     alt="<?= $escape($image['texte_alternatif']) ?>"
                                     class="d-block w-100 menu-detail-image">

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <?php if (count($images) > 1): ?>

                        <button class="carousel-control-prev"
                                type="button"
                                data-bs-target="#menuCarousel"
                                data-bs-slide="prev">

                            <span class="carousel-control-prev-icon"
                                  aria-hidden="true"></span>

                            <span class="visually-hidden">
                                Image précédente
                            </span>

                        </button>

                        <button class="carousel-control-next"
                                type="button"
                                data-bs-target="#menuCarousel"
                                data-bs-slide="next">

                            <span class="carousel-control-next-icon"
                                  aria-hidden="true"></span>

                            <span class="visually-hidden">
                                Image suivante
                            </span>

                        </button>

                    <?php endif; ?>

                </div>

            <?php else: ?>

                <div class="menu-placeholder menu-placeholder-large mb-4">

                    <span class="menu-placeholder-brand">
                        Vite &amp; Gourmand
                    </span>

                    <span>Image à venir</span>

                </div>

            <?php endif; ?>

            <p class="lead mb-5">

                <?= nl2br($escape($menu['description'])) ?>

            </p>

            <!-- COMPOSITION -->

            <section aria-labelledby="composition-title">

                <p class="section-label">
                    Les saveurs de votre menu
                </p>

                <h2 id="composition-title" class="mb-4">
                    Composition du menu
                </h2>

                <?php foreach ($categories as $categorie => $titre): ?>

                    <div class="mb-5">

                        <h3 class="menu-category-title">

                            <?= $escape($titre) ?>

                        </h3>

                        <?php if (empty($platsParCategorie[$categorie])): ?>

                            <p class="text-muted">

                                Aucun plat renseigné dans cette catégorie.

                            </p>

                        <?php else: ?>

                            <div class="row g-3">

                                <?php foreach ($platsParCategorie[$categorie] as $plat): ?>

                                    <div class="col-md-6">

                                        <article class="card h-100">

                                            <div class="card-body">

                                                <h4 class="h5 mb-3">

                                                    <?= $escape($plat['nom']) ?>

                                                </h4>

                                                <p class="text-muted">

                                                    <?= nl2br($escape(
                                                        $plat['description'] ?? ''
                                                    )) ?>

                                                </p>

                                                <div class="allergen-box">

                                                    <p class="small fw-bold mb-1">
                                                        Allergènes
                                                    </p>

                                                    <?php if (!empty($plat['allergenes'])): ?>

                                                        <p class="small text-danger mb-0">

                                                            <?= $escape(
                                                                $plat['allergenes']
                                                            ) ?>

                                                        </p>

                                                    <?php else: ?>

                                                        <p class="small text-muted mb-0">

                                                            Allergènes non renseignés

                                                        </p>

                                                    <?php endif; ?>

                                                </div>

                                            </div>

                                        </article>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </section>

            <!-- INFORMATIONS -->

            <section class="card mb-4"
                     aria-labelledby="informations-title">

                <div class="card-body">

                    <h2 id="informations-title" class="h4 mb-4">
                        Informations du menu
                    </h2>

                    <dl class="mb-0">

                        <dt>Thème</dt>

                        <dd>

                            <?= $escape(
                                $menu['theme'] ?? 'Non précisé'
                            ) ?>

                        </dd>

                        <dt>Régime alimentaire</dt>

                        <dd>

                            <?= $escape(
                                $menu['regime'] ?? 'Non précisé'
                            ) ?>

                        </dd>

                        <dt>Nombre minimum de personnes</dt>

                        <dd class="mb-0">

                            <?= (int) $menu['nombre_personnes_min'] ?>

                        </dd>

                    </dl>

                </div>

            </section>

            <!-- CONDITIONS -->

            <section class="card"
                     aria-labelledby="conditions-title">

                <div class="card-body">

                    <h2 id="conditions-title" class="h4 mb-3">

                        Conditions de commande

                    </h2>

                    <p class="mb-0">

                        <?= nl2br($escape($menu['conditions'])) ?>

                    </p>

                </div>

            </section>

        </div>

        <!-- RESUME DE COMMANDE -->

        <div class="col-lg-4">

            <aside class="card order-summary"
                   aria-labelledby="order-summary-title">

                <div class="card-body">

                    <h2 id="order-summary-title" class="h4 mb-4">

                        Votre menu

                    </h2>

                    <p class="text-muted mb-1">

                        Prix du menu

                    </p>

                    <p class="display-5 fw-bold text-primary mb-4">

                        <?= number_format(
                            (float) $menu['prix'],
                            2,
                            ',',
                            ' '
                        ) ?> €

                    </p>

                    <hr>

                    <p>

                        <strong>Nombre minimum :</strong><br>

                        <?= (int) $menu['nombre_personnes_min'] ?>

                        personnes

                    </p>

                    <p>

                        <strong>Disponibilité :</strong><br>

                        <?php if ($stockDisponible > 0): ?>

                            <span class="availability-label">

                                <?= $stockDisponible ?> disponible(s)

                            </span>

                        <?php else: ?>

                            <span class="text-danger fw-bold">

                                Indisponible

                            </span>

                        <?php endif; ?>

                    </p>

                    <?php if ($stockDisponible > 0): ?>

                        <a href="/menus/<?= $menuId ?>/commander"
                           class="btn btn-primary btn-lg w-100 mt-3">

                            Commander ce menu

                        </a>

                    <?php else: ?>

                        <button type="button"
                                class="btn btn-secondary w-100 mt-3"
                                disabled>

                            Menu indisponible

                        </button>

                    <?php endif; ?>

                    <a href="/contact"
                       class="btn btn-outline-primary w-100 mt-3">

                        Une question ?

                    </a>

                </div>

            </aside>

        </div>

    </div>

    <div class="mt-5">

        <a href="/menus" class="btn btn-outline-primary">

            &larr; Retour aux menus

        </a>

    </div>

</main>