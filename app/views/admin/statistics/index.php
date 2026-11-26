<?php

declare(strict_types=1);

$escape = static fn($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$money = static fn(int $centimes): string =>
    number_format($centimes / 100, 2, ',', ' ') . ' €';

$maxOrders = 1;
$maxRevenue = 1;

foreach ($statistics as $row) {
    $maxOrders = max(
        $maxOrders,
        (int) $row['nombre_commandes']
    );

    $maxRevenue = max(
        $maxRevenue,
        (int) $row['chiffre_affaires_centimes']
    );
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= $escape($pageTitle) ?></title>

    <link rel="stylesheet"
          href="/assets/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<header class="bg-dark text-white py-3">

    <div class="container d-flex
                justify-content-between
                align-items-center flex-wrap gap-3">

        <span class="h5 mb-0">
            Vite &amp; Gourmand
        </span>

        <a href="/admin"
           class="btn btn-outline-light">

            Retour à l'administration

        </a>

    </div>

</header>

<main class="container py-5">

    <div class="mb-4">

        <h1 class="fw-bold">
            Statistiques commerciales
        </h1>

        <p class="text-muted">
            Analyse des commandes et du chiffre d'affaires.
        </p>

        <span class="badge bg-success">
            MongoDB
        </span>

    </div>

    <?php foreach ($errors as $error): ?>

        <div class="alert alert-danger" role="alert">

            <?= $escape($error) ?>

        </div>

    <?php endforeach; ?>

    <!-- FILTRES -->

    <section class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h2 class="h5 fw-bold mb-3">
                Filtrer les statistiques
            </h2>

            <form method="GET"
                  action="/admin/statistiques"
                  class="row g-3 align-items-end">

                <div class="col-md-4">

                    <label for="menu_id"
                           class="form-label">
                        Menu
                    </label>

                    <select name="menu_id"
                            id="menu_id"
                            class="form-select">

                        <option value="">
                            Tous les menus
                        </option>

                        <?php foreach ($menus as $menu): ?>

                            <option
                                value="<?= (int) $menu['id'] ?>"
                                <?= $menuId === (int) $menu['id']
                                    ? 'selected' : '' ?>>

                                <?= $escape($menu['titre']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="date_debut"
                           class="form-label">
                        Date de début
                    </label>

                    <input type="date"
                           name="date_debut"
                           id="date_debut"
                           class="form-control"
                           value="<?= $escape($dateStart) ?>">

                </div>

                <div class="col-md-4">

                    <label for="date_fin"
                           class="form-label">
                        Date de fin
                    </label>

                    <input type="date"
                           name="date_fin"
                           id="date_fin"
                           class="form-control"
                           value="<?= $escape($dateEnd) ?>">

                </div>

                <div class="col-12 d-flex flex-wrap gap-2">

                    <button type="submit"
                            class="btn btn-primary">
                        Appliquer les filtres
                    </button>

                    <a href="/admin/statistiques"
                       class="btn btn-outline-secondary">
                        Réinitialiser
                    </a>

                </div>

            </form>

        </div>

    </section>

    <?php if ($errors === []): ?>

        <!-- INDICATEURS -->

        <section class="row g-3 mb-4">

            <div class="col-md-4">

                <article class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h2 class="h6 text-muted">
                            Nombre de commandes
                        </h2>

                        <p class="display-6 fw-bold text-primary mb-0">

                            <?= $totalOrders ?>

                        </p>

                    </div>

                </article>

            </div>

            <div class="col-md-4">

                <article class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h2 class="h6 text-muted">
                            Nombre de convives
                        </h2>

                        <p class="display-6 fw-bold mb-0">

                            <?= $totalPeople ?>

                        </p>

                    </div>

                </article>

            </div>

            <div class="col-md-4">

                <article class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h2 class="h6 text-muted">
                            Chiffre d'affaires réalisé
                        </h2>

                        <p class="display-6 fw-bold text-success mb-0">

                            <?= $money($totalRevenue) ?>

                        </p>

                    </div>

                </article>

            </div>

        </section>

        <?php if ($statistics === []): ?>

            <div class="alert alert-info">

                Aucune commande ne correspond aux filtres.

            </div>

        <?php else: ?>

            <!-- GRAPHIQUES -->

            <div class="row g-4 mb-4">

                <section class="col-lg-6">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body p-4">

                            <h2 class="h5 fw-bold mb-4">
                                Commandes par menu
                            </h2>

                            <?php foreach ($statistics as $row): ?>

                                <?php

                                $count = (int)
                                    $row['nombre_commandes'];

                                $width = round(
                                    $count / $maxOrders * 100,
                                    2
                                );

                                ?>

                                <div class="mb-4">

                                    <div class="d-flex
                                                justify-content-between
                                                gap-2 mb-2">

                                        <span>
                                            <?= $escape($row['menu_titre']) ?>
                                        </span>

                                        <strong>
                                            <?= $count ?>
                                        </strong>

                                    </div>

                                    <div class="progress" aria-hidden="true"
                                         style="height: 24px">

                                        <div class="progress-bar bg-primary"
                                             role="progressbar"
                                             aria-label="<?= $escape($row['menu_titre']) ?>"
                                             aria-valuenow="<?= $count ?>"
                                             aria-valuemin="0"
                                             aria-valuemax="<?= $maxOrders ?>"
                                             style="width: <?= $width ?>%">
                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </section>

                <section class="col-lg-6">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body p-4">

                            <h2 class="h5 fw-bold mb-4">
                                Chiffre d'affaires par menu
                            </h2>

                            <?php foreach ($statistics as $row): ?>

                                <?php

                                $revenue = (int)
                                    $row['chiffre_affaires_centimes'];

                                $width = round(
                                    $revenue / $maxRevenue * 100,
                                    2
                                );

                                ?>

                                <div class="mb-4">

                                    <div class="d-flex
                                                justify-content-between
                                                gap-2 mb-2">

                                        <span>
                                            <?= $escape($row['menu_titre']) ?>
                                        </span>

                                        <strong>
                                            <?= $money($revenue) ?>
                                        </strong>

                                    </div>

                                    <div class="progress" aria-hidden="true"
                                         style="height: 24px">

                                        <div class="progress-bar bg-success"
                                             role="progressbar"
                                             aria-label="<?= $escape($row['menu_titre']) ?>"
                                             aria-valuenow="<?= $revenue ?>"
                                             aria-valuemin="0"
                                             aria-valuemax="<?= $maxRevenue ?>"
                                             aria-valuetext="<?= $escape($money($revenue)) ?>"
                                             style="width: <?= $width ?>%">
                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                </section>

            </div>

            <!-- TABLEAU -->

            <section class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <h2 class="h5 fw-bold mb-3">
                        Détail des statistiques
                    </h2>

                    <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                        <table class="table table-hover align-middle"><caption class="visually-hidden">Statistiques commerciales par menu</caption>

                            <thead class="table-light">

                                <tr>
                                    <th scope="col">Menu</th>
                                    <th scope="col">Commandes</th>
                                    <th scope="col">Convives</th>
                                    <th scope="col">Chiffre d'affaires</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($statistics as $row): ?>

                                    <tr>

                                        <td>
                                            <?= $escape($row['menu_titre']) ?>
                                        </td>

                                        <td>
                                            <?= (int) $row['nombre_commandes'] ?>
                                        </td>

                                        <td>
                                            <?= (int) $row['nombre_personnes'] ?>
                                        </td>

                                        <td>
                                            <?= $money(
                                                (int) $row['chiffre_affaires_centimes']
                                            ) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                            <tfoot class="table-light fw-bold">

                                <tr>

                                    <th scope="row">Total</th>
                                    <td><?= $totalOrders ?></td>
                                    <td><?= $totalPeople ?></td>
                                    <td><?= $money($totalRevenue) ?></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                </div>

            </section>

        <?php endif; ?>

        <p class="small text-muted">

            Les commandes annulées et refusées sont exclues.
            Le chiffre d'affaires réalisé correspond uniquement
            aux commandes terminées.
            Les filtres utilisent la date de création des commandes.
            Les statistiques sont synchronisées à chaque consultation.

        </p>

    <?php endif; ?>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
