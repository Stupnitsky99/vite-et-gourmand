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

    <nav aria-label="Fil d'Ariane" class="mb-4">

        <a href="/menus" class="text-decoration-none">
            &larr; Retour aux menus
        </a>

    </nav>

    <div class="row g-4">

        <!-- Colonne principale -->

        <div class="col-lg-8">

            <h1 class="mb-4">
                <?= $escape($menu['titre']) ?>
            </h1>

            <!-- Galerie des images -->

            <?php if (!empty($images)): ?>

                <div
                    id="menuCarousel"
                    class="carousel slide mb-4"
                    aria-label="Galerie des images du menu"
                >

                    <div class="carousel-inner rounded">

                        <?php foreach ($images as $index => $image): ?>

                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">

                                <img
                                    src="<?= $escape($image['chemin']) ?>"
                                    alt="<?= $escape($image['texte_alternatif']) ?>"
                                    class="d-block w-100"
                                    style="height: clamp(220px, 40vw, 400px); object-fit: cover;"
                                >

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <?php if (count($images) > 1): ?>

                        <button
                            class="carousel-control-prev"
                            type="button"
                            data-bs-target="#menuCarousel"
                            data-bs-slide="prev"
                        >

                            <span
                                class="carousel-control-prev-icon"
                                aria-hidden="true"
                            ></span>

                            <span class="visually-hidden">
                                Image précédente
                            </span>

                        </button>

                        <button
                            class="carousel-control-next"
                            type="button"
                            data-bs-target="#menuCarousel"
                            data-bs-slide="next"
                        >

                            <span
                                class="carousel-control-next-icon"
                                aria-hidden="true"
                            ></span>

                            <span class="visually-hidden">
                                Image suivante
                            </span>

                        </button>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <p class="lead">
                <?= nl2br($escape($menu['description'])) ?>
            </p>

            <!-- Composition du menu -->

            <section class="mt-5"
                     aria-labelledby="composition-title">

                <h2 id="composition-title" class="h3 mb-4">
                    Composition du menu
                </h2>

                <?php foreach ($categories as $categorie => $titre): ?>

                    <div class="mb-4">

                        <h3 class="h5 text-primary mb-3">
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

                                        <article class="card h-100 shadow-sm">

                                            <div class="card-body">

                                                <h4 class="card-title h6">
                                                    <?= $escape($plat['nom']) ?>
                                                </h4>

                                                <p class="card-text text-muted">

                                                    <?= nl2br($escape(
                                                        $plat['description'] ?? ''
                                                    )) ?>

                                                </p>

                                                <!-- Allergènes -->

                                                <div class="mt-3">

                                                    <p class="small mb-1">
                                                        <strong>Allergènes :</strong>
                                                    </p>

                                                    <?php if (!empty($plat['allergenes'])): ?>

                                                        <p class="small text-danger mb-0">
                                                            <?= $escape($plat['allergenes']) ?>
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

            <hr class="my-4">

            <!-- Informations du menu -->

            <section aria-labelledby="informations-title">

                <h2 id="informations-title" class="h4 mb-3">
                    Informations du menu
                </h2>

                <p>
                    <strong>Thème :</strong>

                    <?= $escape(
                        $menu['theme'] ?? 'Non précisé'
                    ) ?>
                </p>

                <p>
                    <strong>Régime alimentaire :</strong>

                    <?= $escape(
                        $menu['regime'] ?? 'Non précisé'
                    ) ?>
                </p>

                <p>
                    <strong>Nombre minimum de personnes :</strong>

                    <?= (int) $menu['nombre_personnes_min'] ?>
                </p>

            </section>

            <!-- Conditions de commande -->

            <section class="mt-4"
                     aria-labelledby="conditions-title">

                <h2 id="conditions-title" class="h4 mb-3">
                    Conditions de commande
                </h2>

                <p>
                    <?= nl2br($escape($menu['conditions'])) ?>
                </p>

            </section>

        </div>

        <!-- Colonne de droite -->

        <div class="col-lg-4">

            <div class="card shadow-sm">

                <div class="card-body">

                    <h2 class="h5">
                        Votre menu
                    </h2>

                    <p class="text-muted mb-2">
                        Prix du menu
                    </p>

                    <p class="fs-2 fw-bold text-primary">

                        <?= number_format(
                            (float) $menu['prix'],
                            2,
                            ',',
                            ' '
                        ) ?> &euro;

                    </p>

                    <p>
                        <strong>Nombre minimum :</strong>

                        <?= (int) $menu['nombre_personnes_min'] ?>

                        personnes
                    </p>

                    <p>
                        <strong>Disponibilité :</strong>

                        <?= $stockDisponible ?>
                    </p>

                    <?php if ($stockDisponible > 0): ?>

                        <a
                            href="/menus/<?= $menuId ?>/commander"
                            class="btn btn-primary w-100"
                        >
                            Commander ce menu
                        </a>

                    <?php else: ?>

                        <button
                            type="button"
                            class="btn btn-secondary w-100"
                            disabled
                        >
                            Menu indisponible
                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</main>
