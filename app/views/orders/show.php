<?php

declare(strict_types=1);

// Sécuriser l'affichage des données.
function escapeOrderValue(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Afficher les prix en euros.
function formatOrderDetailPrice(mixed $amount): string
{
    return number_format(
        (float) $amount,
        2,
        ',',
        ' '
    ) . ' €';
}

// Afficher les dates au format français.
function formatOrderDetailDate(string $date): string
{
    try {
        return (new DateTimeImmutable($date))->format('d/m/Y');
    } catch (Exception $e) {
        return $date;
    }
}

// Afficher uniquement les heures et minutes.
function formatOrderDetailTime(string $time): string
{
    return substr($time, 0, 5);
}

// Déterminer le libellé et la couleur du statut.
function getOrderDetailStatus(string $status): array
{
    $statuses = [
        'en_attente' => ['En attente', 'warning'],
        'acceptee' => ['Acceptée', 'info'],
        'en_preparation' => ['En préparation', 'primary'],
        'en_livraison' => ['En livraison', 'primary'],
        'livree' => ['Livrée', 'success'], 'attente_retour_materiel' => ['En attente du retour de matériel', 'warning'],
        'terminee' => ['Terminée', 'success'],
        'annulee' => ['Annulée', 'danger'],
        'refusee' => ['Refusée', 'danger']
    ];

    $status = str_replace(' ', '_', trim($status));

    return $statuses[$status] ?? [
        ucfirst(str_replace('_', ' ', $status)),
        'secondary'
    ];
}

$orderId = (int) $order['id'];

$statusCode = (string) $order['statut'];
$status = getOrderDetailStatus($statusCode);

// Le client peut annuler uniquement une commande en attente.
$canCancel = $statusCode === 'en_attente';

// Préparer le jeton CSRF si nécessaire.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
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
        <?= escapeOrderValue($pageTitle) ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f5f7f9;
        }

        .detail-card {
            border: 0;
            border-radius: 15px;
        }

        .info-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .info-value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 15px;
        }

        .total-row {
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
            font-size: 1.3rem;
            font-weight: bold;
        }
    </style>
</head>

<body>

<main class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Retour -->

            <a
                href="/commandes"
                class="text-decoration-none text-secondary"
            >
                ← Retour à mes commandes
            </a>

            <!-- Titre -->

            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 my-4">

                <div>
                    <h1 class="h2 fw-bold">
                        Détail de la commande
                    </h1>

                    <p class="text-muted mb-0">
                        Commande n° <?= $orderId ?>
                    </p>
                </div>

                <span class="badge text-bg-<?=
                    escapeOrderValue($status[1])
                ?> fs-6">
                    <?= escapeOrderValue($status[0]) ?>
                </span>

            </div>

            <!-- Message selon le statut -->

            <?php if ($statusCode === 'annulee'): ?>

                <div class="alert alert-danger">
                    Cette commande a été annulée.
                </div>

            <?php elseif ($statusCode === 'en_attente'): ?>

                <div class="alert alert-info">
                    Votre commande a bien été enregistrée
                    et attend sa validation.
                </div>

            <?php endif; ?>

            <!-- Informations de la prestation -->

            <section class="card detail-card shadow-sm mb-4">

                <div class="card-body p-4">

                    <h2 class="h5 fw-bold mb-4">
                        Informations de la prestation
                    </h2>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <p class="info-label">
                                Menu commandé
                            </p>

                            <p class="info-value">
                                <?= escapeOrderValue(
                                    $order['menu_titre']
                                ) ?>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">
                                Nombre de personnes
                            </p>

                            <p class="info-value">
                                <?= (int) $order['nombre_personnes'] ?>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">
                                Date de prestation
                            </p>

                            <p class="info-value">
                                <?= escapeOrderValue(
                                    formatOrderDetailDate(
                                        (string) $order['date_prestation']
                                    )
                                ) ?>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <p class="info-label">
                                Heure de livraison
                            </p>

                            <p class="info-value">
                                <?= escapeOrderValue(
                                    formatOrderDetailTime(
                                        (string) $order['heure_livraison']
                                    )
                                ) ?>
                            </p>
                        </div>

                        <div class="col-12">
                            <p class="info-label">
                                Adresse de livraison
                            </p>

                            <p class="info-value">
                                <?= nl2br(
                                    escapeOrderValue(
                                        $order['adresse_livraison']
                                    )
                                ) ?>
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <!-- Récapitulatif financier -->

            <section class="card detail-card shadow-sm mb-4">

                <div class="card-body p-4">

                    <h2 class="h5 fw-bold mb-4">
                        Récapitulatif financier
                    </h2>

                    <div class="price-row">
                        <span>Prix du menu</span>

                        <strong>
                            <?= formatOrderDetailPrice(
                                $order['prix_menu']
                            ) ?>
                        </strong>
                    </div>

                    <div class="price-row">
                        <span>Réduction</span>

                        <span class="text-success">
                            − <?= formatOrderDetailPrice(
                                $order['reduction']
                            ) ?>
                        </span>
                    </div>

                    <div class="price-row">
                        <span>Frais de livraison</span>

                        <strong>
                            <?= formatOrderDetailPrice(
                                $order['frais_livraison']
                            ) ?>
                        </strong>
                    </div>

                    <div class="price-row total-row">
                        <span>Total</span>

                        <span class="text-success">
                            <?= formatOrderDetailPrice(
                                $order['prix_total']
                            ) ?>
                        </span>
                    </div>

                </div>
            </section>
<!-- Modification de la commande -->

<?php if ($statusCode === 'en_attente'): ?>

    <section class="card detail-card shadow-sm mb-4">

        <div class="card-body p-4">

            <h2 class="h5 fw-bold">
                Modifier cette commande
            </h2>

            <p class="text-muted">
                Vous pouvez modifier les informations de votre
                commande tant qu'elle est en attente.
            </p>

            <a
                href="/commandes/<?= $orderId ?>/modifier"
                class="btn btn-outline-primary"
            >
                Modifier ma commande
            </a>

        </div>

    </section>

<?php endif; ?>

            <!-- Annulation -->

            <?php if ($canCancel): ?>

                <section class="card detail-card shadow-sm mb-4">

                    <div class="card-body p-4">

                        <h2 class="h5 fw-bold">
                            Annuler cette commande
                        </h2>

                        <p class="text-muted">
                            Vous pouvez annuler votre commande
                            tant qu'elle n'a pas été acceptée.
                        </p>

                        <form
                            action="/commandes/<?= $orderId ?>/annuler"
                            method="POST"
                            onsubmit="return confirm(
                                'Voulez-vous vraiment annuler cette commande ?'
                            );"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= escapeOrderValue(
                                    $csrfToken
                                ) ?>"
                            >

                            <button
                                type="submit"
                                class="btn btn-outline-danger"
                            >
                                Annuler ma commande
                            </button>

                        </form>

                    </div>

                </section>

            <?php endif; ?>

            <!-- Avis client -->

<?php if ($statusCode === 'terminee'): ?>

    <section class="card detail-card shadow-sm mb-4">

        <div class="card-body p-4">

            <h2 class="h5 fw-bold">
                Votre avis nous intéresse
            </h2>

            <p class="text-muted">
                Votre commande est terminée.
                Partagez votre expérience avec notre équipe.
            </p>

            <a href="/commandes/<?= $orderId ?>/avis"
               class="btn btn-outline-success">

                Donner ou consulter mon avis

            </a>

        </div>

    </section>

<?php endif; ?>

            <!-- Navigation -->

            <div class="d-flex flex-wrap gap-3">

                <a
                    href="/commandes"
                    class="btn btn-success"
                >
                    Mes commandes
                </a>

                <a
                    href="/menus"
                    class="btn btn-outline-secondary"
                >
                    Retour aux menus
                </a>

            </div>

        </div>
    </div>

</main>

</body>
</html>
