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

    <!-- BANNIERE PRINCIPALE -->

    <section class="hero text-center">

        <div class="container">

            <p class="hero-label mb-4">
                Traiteur à Bordeaux depuis 25 ans
            </p>

            <h1>
                Des moments gourmands,<br>
                des souvenirs inoubliables.
            </h1>

            <p class="lead mb-4">
                Vite &amp; Gourmand accompagne vos événements
                avec des menus savoureux, variés et adaptés
                à vos envies.
            </p>

            <div class="d-flex justify-content-center
                        flex-wrap gap-3 mt-4">

                <a href="/menus"
                   class="btn btn-light btn-lg">

                    Découvrir nos menus

                </a>

                <a href="/contact"
                   class="btn btn-outline-light btn-lg">

                    Contactez-nous

                </a>

            </div>

        </div>

    </section>

    <!-- PRESENTATION DE L'ENTREPRISE -->

    <section class="section-white section-spacing">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5 text-center">

                    <img src="/assets/images/savoir-faire.webp"
     alt="Le savoir-faire de notre équipe de traiteurs"
     class="home-photo mb-4"
     loading="lazy"
     decoding="async">

                    <div class="experience-block">

                        <span class="experience-number">
                            25
                        </span>

                        <p class="fs-4 fw-bold mb-0">
                            ans de savoir-faire
                        </p>

                        <p class="mb-0">
                            À Bordeaux
                        </p>

                    </div>

                </div>

                <div class="col-lg-7">

                    <p class="section-label">
                        Notre histoire
                    </p>

                    <h2 class="mb-4">
                        La passion du goût,
                        le plaisir de partager.
                    </h2>

                    <p>
                        Depuis 25 ans, Vite &amp; Gourmand
                        accompagne les particuliers et les
                        professionnels dans l'organisation
                        de leurs repas et événements.
                    </p>

                    <p>
                        Repas de famille, fêtes, réceptions
                        ou événements professionnels :
                        découvrez des menus adaptés à vos
                        besoins et à vos préférences alimentaires.
                    </p>

                    <a href="/menus"
                       class="btn btn-primary mt-3">

                        Explorer nos menus

                    </a>

                </div>

            </div>

        </div>

    </section>

    <!-- NOTRE SAVOIR-FAIRE -->

    <section class="section-spacing">

        <div class="container">

            <div class="section-heading">

                <p class="section-label">
                    Nos engagements
                </p>

                <h2>
                    Notre savoir-faire à votre service
                </h2>

                <p class="text-muted">
                    Une prestation adaptée à vos événements
                    et à vos envies.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <article class="feature-card">

                        <span class="feature-number"
                              aria-hidden="true">
                            01
                        </span>

                        <h3 class="h4">
                            Des menus variés
                        </h3>

                        <p class="text-muted mb-0">
                            Des menus adaptés à vos événements,
                            à vos envies et à vos régimes alimentaires.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="feature-card">

                        <span class="feature-number"
                              aria-hidden="true">
                            02
                        </span>

                        <h3 class="h4">
                            Une équipe expérimentée
                        </h3>

                        <p class="text-muted mb-0">
                            25 ans de savoir-faire au service
                            de vos moments importants.
                        </p>

                    </article>

                </div>

                <div class="col-md-4">

                    <article class="feature-card">

                        <span class="feature-number"
                              aria-hidden="true">
                            03
                        </span>

                        <h3 class="h4">
                            Un service de livraison
                        </h3>

                        <p class="text-muted mb-0">
                            Commandez vos menus et profitez
                            de notre service de livraison.
                        </p>

                    </article>

                </div>

            </div>

        </div>

    </section>

    <!-- VOS EVENEMENTS -->

    <section class="section-white section-spacing">

        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <p class="section-label">
                        Vos événements
                    </p>

                    <h2 class="mb-4">
                        Chaque occasion mérite un moment gourmand.
                    </h2>

                    <p>
                        Mariages, anniversaires, repas de famille
                        ou événements professionnels : Vite &amp; Gourmand
                        vous accompagne dans vos moments importants.
                    </p>

                    <p>
                        Découvrez nos différentes formules et
                        choisissez le menu adapté à votre événement.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <a href="/menus"
                           class="btn btn-primary">
                            Découvrir nos menus
                        </a>

                        <a href="/contact"
                           class="btn btn-outline-primary">
                            Parlons de votre événement
                        </a>

                    </div>

                </div>

                <div class="col-lg-6">

                    <img src="/assets/images/evenements.webp"
                         alt="Présentation d'une réception avec service traiteur"
                         class="home-photo home-event-photo"
                         loading="lazy"
                         decoding="async">

                </div>

            </div>

        </div>

    </section>

    <!-- AVIS CLIENTS -->

    <section class="section-white section-spacing"
             id="avis">

        <div class="container">

            <div class="section-heading">

                <p class="section-label">
                    Votre satisfaction
                </p>

                <h2>
                    Les avis de nos clients
                </h2>

            </div>

            <?php if ($nombreAvis > 0): ?>

                <div class="text-center mb-5">

                    <p class="display-5 fw-bold text-primary mb-1">

                        <?= number_format(
                            $noteMoyenne,
                            1,
                            ',',
                            ' '
                        ) ?>/5

                    </p>

                    <p class="text-muted">

                        Moyenne sur <?= (int) $nombreAvis ?>
                        avis validé<?= $nombreAvis > 1 ? 's' : '' ?>

                    </p>

                </div>

                <div class="row g-4">

                    <?php foreach ($avis as $item): ?>

                        <?php
                        $note = max(
                            0,
                            min(5, (int) $item['note'])
                        );
                        ?>

                        <div class="col-md-6 col-lg-4">

                            <article class="card h-100">

                                <div class="card-body p-4">

                                    <div class="review-stars mb-3"
                                         aria-hidden="true">

                                        <?= str_repeat('★', $note) ?>

                                        <?= str_repeat('☆', 5 - $note) ?>

                                    </div>

                                    <p class="fw-bold">

                                        Note : <?= $note ?>/5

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

                <p class="text-center text-muted">

                    Les premiers avis de nos clients
                    seront bientôt disponibles.

                </p>

            <?php endif; ?>

        </div>

    </section>

    <!-- HORAIRES D'OUVERTURE -->

    <section class="section-spacing"
             id="horaires">

        <div class="container">

            <div class="section-heading">

                <p class="section-label">
                    À votre disposition
                </p>

                <h2>
                    Nos horaires d'ouverture
                </h2>

            </div>

            <div class="row justify-content-center">

                <div class="col-md-8 col-lg-6">

                    <div class="card">

                        <div class="card-body">

                            <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                                <table class="table align-middle mb-0">

                                    <caption class="visually-hidden">

                                        Horaires d'ouverture de la semaine

                                    </caption>

                                    <thead>

                                        <tr>

                                            <th scope="col">
                                                Jour
                                            </th>

                                            <th scope="col">
                                                Horaires
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php foreach ($jours as $jour): ?>

                                            <?php
                                            $horaire =
                                                $horaires[$jour] ?? null;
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

            </div>

        </div>

    </section>

    <!-- APPEL A L'ACTION -->

    <section class="home-cta text-center">

        <div class="container">

            <h2 class="mb-3">

                Préparons ensemble votre prochain événement.

            </h2>

            <p class="lead mb-4">

                Découvrez nos menus ou contactez notre équipe.

            </p>

            <div class="d-flex justify-content-center
                        flex-wrap gap-3">

                <a href="/menus"
                   class="btn btn-light btn-lg">

                    Voir les menus

                </a>

                <a href="/contact"
                   class="btn btn-outline-light btn-lg">

                    Nous contacter

                </a>

            </div>

        </div>

    </section>

</main>