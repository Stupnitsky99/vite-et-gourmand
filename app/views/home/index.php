<?php

function escapeHome(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<main>

    <!-- Présentation de l'entreprise -->

    <section class="bg-light py-5">

        <div class="container text-center py-5">

            <h1 class="display-5 fw-bold">
                Bienvenue chez Vite &amp; Gourmand
            </h1>

            <p class="lead mt-3">
                Votre traiteur à Bordeaux depuis 25 ans.
            </p>

            <p class="text-muted">
                Découvrez nos menus pour vos événements
                et profitez de notre savoir-faire.
            </p>

            <div class="d-flex justify-content-center
                        flex-wrap gap-3 mt-4">

                <a href="/menus"
                   class="btn btn-success btn-lg">
                    Découvrir nos menus
                </a>

                <a href="/connexion"
                   class="btn btn-outline-dark btn-lg">
                    Mon espace
                </a>
                <a href="/contact"
                class="btn btn-outline-success btn-lg">
                    Contactez-nous
                </a>

            </div>

        </div>

    </section>

    <!-- Présentation du savoir-faire -->

    <section class="container py-5">

        <h2 class="text-center fw-bold mb-4">
            Notre savoir-faire
        </h2>

        <div class="row g-4">

            <div class="col-md-4">

                <article class="card h-100 border-0 shadow-sm">

                    <div class="card-body p-4 text-center">

                        <h3 class="h5 fw-bold">
                            Des menus variés
                        </h3>

                        <p class="text-muted mb-0">
                            Des menus adaptés à vos événements,
                            à vos envies et à vos régimes alimentaires.
                        </p>

                    </div>

                </article>

            </div>

            <div class="col-md-4">

                <article class="card h-100 border-0 shadow-sm">

                    <div class="card-body p-4 text-center">

                        <h3 class="h5 fw-bold">
                            Une équipe expérimentée
                        </h3>

                        <p class="text-muted mb-0">
                            25 ans de savoir-faire au service
                            de vos moments importants.
                        </p>

                    </div>

                </article>

            </div>

            <div class="col-md-4">

                <article class="card h-100 border-0 shadow-sm">

                    <div class="card-body p-4 text-center">

                        <h3 class="h5 fw-bold">
                            Un service de livraison
                        </h3>

                        <p class="text-muted mb-0">
                            Commandez vos menus et profitez
                            de notre service de livraison.
                        </p>

                    </div>

                </article>

            </div>

        </div>

    </section>

    <!-- Avis clients -->

    <section class="bg-light py-5" id="avis">

        <div class="container">

            <h2 class="text-center fw-bold mb-3">
                Les avis de nos clients
            </h2>

            <?php if ($nombreAvis > 0): ?>

                <div class="text-center mb-5">

                    <p class="display-6 fw-bold mb-1">

                        <?= number_format(
                            $noteMoyenne,
                            1,
                            ',',
                            ' '
                        ) ?>/5

                    </p>

                    <p class="text-muted">
                        Moyenne sur <?= $nombreAvis ?>
                        avis validé<?= $nombreAvis > 1 ? 's' : '' ?>
                    </p>

                </div>

                <div class="row g-4">

                    <?php foreach ($avis as $item): ?>

                        <div class="col-md-6 col-lg-4">

                            <article class="card h-100
                                            border-0 shadow-sm">

                                <div class="card-body p-4">

                                    <div class="text-warning fs-5 mb-3"
                                         aria-hidden="true">

                                        <?= str_repeat(
                                            '★',
                                            max(0, min(
                                                5,
                                                (int) $item['note']
                                            ))
                                        ) ?>

                                        <?= str_repeat(
                                            '☆',
                                            5 - max(0, min(
                                                5,
                                                (int) $item['note']
                                            ))
                                        ) ?>

                                    </div>

                                    <p class="fw-bold">
                                        Note :
                                        <?= (int) $item['note'] ?>/5
                                    </p>

                                    <p class="text-break">

                                        <?= nl2br(escapeHome(
                                            $item['commentaire']
                                        )) ?>

                                    </p>

                                    <hr>

                                    <p class="fw-bold mb-1">

                                        <?= escapeHome(
                                            $item['prenom']
                                        ) ?>

                                    </p>

                                    <p class="small text-muted mb-0">

                                        <?= escapeHome(
                                            $item['menu_titre']
                                        ) ?>

                                    </p>

                                </div>

                            </article>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="text-center text-muted mt-4">
                    Les premiers avis de nos clients
                    seront bientôt disponibles.
                </p>

            <?php endif; ?>

        </div>

    </section>

    <!-- Horaires d'ouverture -->

    <section class="container py-5" id="horaires">

        <h2 class="text-center fw-bold mb-4">
            Nos horaires d'ouverture
        </h2>

        <div class="row justify-content-center">

            <div class="col-md-8 col-lg-6">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <table class="table align-middle mb-0">

                            <caption class="visually-hidden">
                                Horaires d'ouverture de la semaine
                            </caption>

                            <thead>

                                <tr>
                                    <th scope="col">Jour</th>
                                    <th scope="col">Horaires</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php foreach ($jours as $jour): ?>

                                <?php
                                $horaire = $horaires[$jour] ?? null;
                                ?>

                                <tr>

                                    <th scope="row">

                                        <?= escapeHome(
                                            ucfirst($jour)
                                        ) ?>

                                    </th>

                                    <td>

                                        <?php if (!$horaire): ?>

                                            <span class="text-muted">
                                                Non renseigné
                                            </span>

                                        <?php elseif ($horaire['ferme']): ?>

                                            <span class="text-danger">
                                                Fermé
                                            </span>

                                        <?php else: ?>

                                            <?= escapeHome(substr(
                                                $horaire['heure_ouverture'],
                                                0,
                                                5
                                            )) ?>

                                            -

                                            <?= escapeHome(substr(
                                                $horaire['heure_fermeture'],
                                                0,
                                                5
                                            )) ?>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>