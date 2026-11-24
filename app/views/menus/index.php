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

    <?php if (empty($menus)): ?>

        <div class="alert alert-info text-center">
            Aucun menu disponible pour le moment.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($menus as $menu): ?>

                <div class="col-md-6 col-lg-4">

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
