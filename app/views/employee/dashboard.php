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

$labels = [
    'en_attente' => 'En attente',
    'acceptee' => 'Acceptée',
    'en_preparation' => 'En préparation',
    'en_livraison' => 'En livraison',
    'livree' => 'Livrée', 'attente_retour_materiel' => 'En attente du retour de matériel',
    'terminee' => 'Terminée',
    'annulee' => 'Annulée',
    'refusee' => 'Refusée'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?></title>

    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark"
     aria-label="Navigation espace employé">

    <div class="container-fluid px-4 gap-3">

        <a class="navbar-brand" href="/employe">
            Vite &amp; Gourmand | Employé
        </a>

        <div class="d-flex flex-wrap align-items-center gap-2">

            <a href="/" class="btn btn-outline-light">
                Retour à l'accueil
            </a>

            <form action="/logout" method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit" class="btn btn-outline-light">
                    Déconnexion
                </button>

            </form>

        </div>

    </div>

</nav>

<main class="container-fluid px-4 py-5">

    <h1 class="h2 fw-bold">
        Tableau de bord employé
    </h1>

    <p class="text-muted mb-4">
        Bienvenue <?= e($_SESSION['user_prenom'] ?? '') ?>
    </p>

    <!-- Navigation employé -->

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="/employe"
           class="btn btn-primary">
            Commandes
        </a>

        <a href="/employe/menus"
           class="btn btn-outline-primary">
            Gestion des menus
        </a>

        <a href="/employe/plats"
           class="btn btn-outline-primary">
            Gestion des plats
        </a>

        <a href="/employe/horaires"
           class="btn btn-outline-primary">
            Gestion des horaires
        </a>

        <a href="/employe/avis"
           class="btn btn-outline-primary">
            Gestion des avis
        </a>

    </div>

    <!-- Statistiques -->

    <div class="row g-3 mb-5">

        <?php foreach ([
            'en_attente',
            'en_preparation',
            'terminee'
        ] as $key): ?>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <p class="text-muted">
                            <?= e($labels[$key]) ?>
                        </p>

                        <h2 class="fw-bold">
                            <?= (int) ($statistics[$key] ?? 0) ?>
                        </h2>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>

    <!-- Gestion des commandes -->

    <section class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h2 class="h4 mb-4">
                Gestion des commandes
            </h2>

            <!-- Filtres -->

            <form method="GET"
                  action="/employe"
                  class="row g-3 mb-4">

                <div class="col-md-5">

                    <label for="client" class="form-label">
                        Rechercher un client
                    </label>

                    <input
                        type="search"
                        id="client"
                        name="client"
                        class="form-control"
                        placeholder="Nom, prénom ou email"
                        value="<?= e($client) ?>"
                    >

                </div>

                <div class="col-md-4">

                    <label for="statut" class="form-label">
                        Statut
                    </label>

                    <select
                        id="statut"
                        name="statut"
                        class="form-select"
                    >

                        <option value="">
                            Tous les statuts
                        </option>

                        <?php foreach ($labels as $key => $label): ?>

                            <option
                                value="<?= e($key) ?>"
                                <?= $status === $key ? 'selected' : '' ?>
                            >
                                <?= e($label) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">

                    <button class="btn btn-primary">
                        Filtrer
                    </button>

                    <a href="/employe"
                       class="btn btn-outline-secondary">
                        Réinitialiser
                    </a>

                </div>

            </form>

            <!-- Liste des commandes -->

            <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                <table class="table table-hover align-middle"><caption class="visually-hidden">Liste des commandes clients</caption>

                    <thead class="table-dark">
                        <tr>
                            <th scope="col">N°</th>
                            <th scope="col">Client</th>
                            <th scope="col">Menu</th>
                            <th scope="col">Personnes</th>
                            <th scope="col">Prestation</th>
                            <th scope="col">Total</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($orders as $order): ?>

                        <tr>

                            <td>
                                #<?= (int) $order['id'] ?>
                            </td>

                            <td>

                                <strong>
                                    <?= e($order['prenom']) ?>
                                    <?= e($order['nom']) ?>
                                </strong>

                                <div class="small text-muted">
                                    <?= e($order['email']) ?>
                                </div>

                                <div class="small">
                                    <?= e($order['telephone']) ?>
                                </div>

                            </td>

                            <td>
                                <?= e($order['menu_titre']) ?>
                            </td>

                            <td>
                                <?= (int) $order['nombre_personnes'] ?>
                            </td>

                            <td>

                                <?= e($order['date_prestation']) ?>

                                <div class="small">
                                    <?= e($order['heure_livraison']) ?>
                                </div>

                                <div class="small text-muted">
                                    <?= e($order['adresse_livraison']) ?>
                                </div>

                            </td>

                            <td>

                                <?= number_format(
                                    (float) $order['prix_total'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> €

                            </td>

                            <td>

                                <span class="badge text-bg-secondary">

                                    <?= e(
                                        $labels[$order['statut']]
                                        ?? $order['statut']
                                    ) ?>

                                </span>

                            </td>

                            <td>

                                <?php
                                $nextStatuses =
                                    $transitions[$order['statut']] ?? [];
                                ?>

                                <?php if ($nextStatuses): ?>

                                    <form
                                        method="POST"
                                        action="/employe/commandes/<?= (int) $order['id'] ?>/statut"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($csrfToken) ?>"
                                        >

                                        <select
                                            name="statut"
                                            class="form-select form-select-sm mb-2"
                                            aria-label="Nouveau statut de la commande <?= (int) $order['id'] ?>"
                                            required
                                        >

                                            <?php foreach ($nextStatuses as $next): ?>

                                                <option value="<?= e($next) ?>">
                                                    <?= e($labels[$next]) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button class="btn btn-success btn-sm">
                                            Valider
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Aucune action
                                    </span>

                                <?php endif; ?>

                                <?php if (in_array(
                                    $order['statut'],
                                    ['en_attente', 'acceptee', 'en_preparation'],
                                    true
                                )): ?>

                                    <a href="/employe/commandes/<?= (int) $order['id'] ?>/modifier"
                                       class="btn btn-outline-primary btn-sm mt-2">
                                        Modifier
                                    </a>

                                <?php endif; ?>

                                <?php if (in_array(
                                    $order['statut'],
                                    Employee::CANCELLABLE_STATUSES,
                                    true
                                )): ?>

                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm mt-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#cancelModal<?= (int) $order['id'] ?>"
                                    >
                                        Annuler
                                    </button>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$orders): ?>

                        <tr>
                            <td colspan="8"
                                class="text-center py-4">
                                Aucune commande trouvée.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</main>

<!-- Fenêtres d'annulation -->

<?php foreach ($orders as $order): ?>

    <?php if (in_array(
        $order['statut'],
        Employee::CANCELLABLE_STATUSES,
        true
    )): ?>

        <div
            class="modal fade"
            id="cancelModal<?= (int) $order['id'] ?>" aria-labelledby="cancelTitle<?= (int) $order['id'] ?>"
            tabindex="-1"
            aria-hidden="true"
        >

            <div class="modal-dialog">

                <div class="modal-content">

                    <form
                        method="POST"
                        action="/employe/commandes/<?= (int) $order['id'] ?>/annuler"
                    >

                        <div class="modal-header">

                            <h2 class="modal-title fs-5" id="cancelTitle<?= (int) $order['id'] ?>">
                                Annuler la commande
                                #<?= (int) $order['id'] ?>
                            </h2>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Fermer"
                            ></button>

                        </div>

                        <div class="modal-body">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e($csrfToken) ?>"
                            >

                            <div class="alert alert-warning">
                                Le client doit avoir été contacté
                                avant toute annulation.
                            </div>

                            <div class="mb-3">

                                <label class="form-label" for="cancelContact<?= (int) $order['id'] ?>">
                                    Mode de contact *
                                </label>

                                <select
                                    name="mode_contact_annulation" id="cancelContact<?= (int) $order['id'] ?>"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Sélectionner
                                    </option>

                                    <option value="telephone">
                                        Téléphone
                                    </option>

                                    <option value="email">
                                        Email
                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label" for="cancelReason<?= (int) $order['id'] ?>">
                                    Motif de l'annulation *
                                </label>

                                <textarea
                                    name="motif_annulation" id="cancelReason<?= (int) $order['id'] ?>"
                                    class="form-control"
                                    rows="4"
                                    required
                                ></textarea>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >
                                Retour
                            </button>

                            <button
                                type="submit"
                                class="btn btn-danger"
                            >
                                Confirmer l'annulation
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    <?php endif; ?>

<?php endforeach; ?>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
