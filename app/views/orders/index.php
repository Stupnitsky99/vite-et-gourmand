<?php

declare(strict_types=1);

function escapeOrderList(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function formatOrderDate(string $date): string
{
    try {
        return (new DateTimeImmutable($date))->format('d/m/Y');
    } catch (Exception $e) {
        return $date;
    }
}

function formatOrderPrice(mixed $amount): string
{
    return number_format(
        (float) $amount,
        2,
        ',',
        ' '
    ) . ' €';
}

function getOrderStatus(string $status): array
{
    $normalized = strtolower(trim($status));
    $normalized = str_replace(' ', '_', $normalized);

    $statuses = [
        'en_attente' => [
            'label' => 'En attente',
            'class' => 'text-bg-warning'
        ],
        'acceptee' => [
            'label' => 'Acceptée',
            'class' => 'text-bg-info'
        ],
        'en_preparation' => [
            'label' => 'En préparation',
            'class' => 'text-bg-primary'
        ],
        'en_livraison' => [
            'label' => 'En livraison',
            'class' => 'text-bg-primary'
        ],
        'livree' => [
            'label' => 'Livrée',
            'class' => 'text-bg-success'
        ],
        'attente_retour_materiel' => ['label' => 'En attente du retour de matériel', 'class' => 'text-bg-warning'], 'terminee' => [
            'label' => 'Terminée',
            'class' => 'text-bg-success'
        ],
        'annulee' => [
            'label' => 'Annulée',
            'class' => 'text-bg-danger'
        ],
        'refusee' => [
            'label' => 'Refusée',
            'class' => 'text-bg-danger'
        ]
    ];

    return $statuses[$normalized] ?? [
        'label' => str_replace('_', ' ', ucfirst($normalized)),
        'class' => 'text-bg-secondary'
    ];
}

$orders = is_array($orders ?? null) ? $orders : [];

$totalOrders = count($orders);
$pendingOrders = 0;
$completedOrders = 0;
$totalAmount = 0.0;

foreach ($orders as $order) {
    $status = strtolower(
        trim((string) ($order['statut'] ?? ''))
    );

    $status = str_replace(' ', '_', $status);

    if ($status === 'en_attente') {
        $pendingOrders++;
    }

    if (in_array(
        $status,
        ['livree', 'attente_retour_materiel', 'terminee'],
        true
    )) {
        $completedOrders++;
    }

    if (!in_array(
        $status,
        ['annulee', 'refusee'],
        true
    )) {
        $totalAmount += (float) ($order['prix_total'] ?? 0);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        <?= escapeOrderList(
            $pageTitle ?? 'Mes commandes - Vite & Gourmand'
        ) ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f5f7f9;
            color: #243040;
        }

        .page-header {
            padding: 1.5rem 0;
        }

        .page-subtitle {
            color: #6c757d;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e8edf2;
            border-radius: 14px;
            padding: 1.5rem;
            height: 100%;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .summary-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .summary-value {
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .orders-card {
            border: 1px solid #e8edf2;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .orders-table {
            margin-bottom: 0;
        }

        .orders-table thead th {
            background-color: #f8fafb;
            color: #526071;
            font-size: 0.85rem;
            font-weight: 600;
            border-bottom: 1px solid #e8edf2;
            padding: 1rem;
            white-space: nowrap;
        }

        .orders-table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .order-number {
            font-weight: 700;
            color: #198754;
        }

        .menu-name {
            font-weight: 600;
        }

        .status-badge {
            padding: 0.5rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 1.5rem;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        @media (max-width: 767px) {
            .page-header {
                padding-top: 0;
            }

            .summary-card {
                padding: 1.1rem;
            }

            .summary-value {
                font-size: 1.4rem;
            }

            .orders-table {
                min-width: 760px;
            }
        }
    </style>
</head>

<body>

<main class="container py-5">

    <!-- En-tete -->

    <div class="page-header">
        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center gap-3">

            <div>
                <h1 class="h2 fw-bold mb-2">
                    Mes commandes
                </h1>

                <p class="page-subtitle mb-0">
                    Retrouvez vos commandes et suivez
                    leur état d'avancement.
                </p>
            </div>

            <a
                href="/menus"
                class="btn btn-success px-4"
            >
                + Nouvelle commande
            </a>

        </div>
    </div>

    <!-- Statistiques -->

    <section class="row g-3 mb-4"
             aria-label="Résumé des commandes">

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <p class="summary-label">
                    Total commandes
                </p>

                <p class="summary-value">
                    <?= $totalOrders ?>
                </p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <p class="summary-label">
                    En attente
                </p>

                <p class="summary-value text-warning">
                    <?= $pendingOrders ?>
                </p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <p class="summary-label">
                    Terminées
                </p>

                <p class="summary-value text-success">
                    <?= $completedOrders ?>
                </p>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <p class="summary-label">
                    Montant des commandes actives
                </p>

                <p class="summary-value">
                    <?= formatOrderPrice($totalAmount) ?>
                </p>
            </div>
        </div>

    </section>

    <!-- Liste des commandes -->

    <section class="card orders-card">

        <div class="card-body p-0">

            <?php if (empty($orders)): ?>

                <div class="empty-state">

                    <div
                        class="empty-state-icon"
                        aria-hidden="true"
                    >
                        🛍️
                    </div>

                    <h2 class="h4 fw-bold">
                        Aucune commande pour le moment
                    </h2>

                    <p class="text-muted mb-4">
                        Découvrez nos menus et passez
                        votre première commande.
                    </p>

                    <a
                        href="/menus"
                        class="btn btn-success"
                    >
                        Découvrir les menus
                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                    <table
                        class="table table-hover
                               orders-table align-middle"
                    >

                        <thead>
                            <tr>
                                <th scope="col">Commande</th>
                                <th scope="col">Menu</th>
                                <th scope="col">Prestation</th>
                                <th scope="col">Personnes</th>
                                <th scope="col">Montant</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($orders as $order): ?>

                            <?php
                            $orderId = (int) $order['id'];

                            $status = getOrderStatus(
                                (string) $order['statut']
                            );
                            ?>

                            <tr>

                                <td>
                                    <span class="order-number">
                                        #<?= $orderId ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="menu-name">
                                        <?= escapeOrderList(
                                            $order['menu_titre']
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= escapeOrderList(
                                        formatOrderDate(
                                            (string) $order[
                                                'date_prestation'
                                            ]
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <?= (int) $order[
                                        'nombre_personnes'
                                    ] ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= formatOrderPrice(
                                        $order['prix_total']
                                    ) ?>
                                </td>

                                <td>
                                    <span class="badge status-badge
                                        <?= escapeOrderList(
                                            $status['class']
                                        ) ?>"
                                    >
                                        <?= escapeOrderList(
                                            $status['label']
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="/commandes/<?= $orderId ?>"
                                        class="btn btn-sm
                                               btn-outline-primary"
                                    >
                                        Voir le détail
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </section>

    <div class="mt-4">
        <a
            href="/"
            class="text-decoration-none text-secondary"
        >
            ← Retour à l'accueil
        </a>
    </div>

</main>

</body>
</html>
