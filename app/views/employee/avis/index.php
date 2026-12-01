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
    'valide' => 'Validé',
    'refuse' => 'Refusé'
];

$colors = [
    'en_attente' => 'warning',
    'valide' => 'success',
    'refuse' => 'danger'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Vite & Gourmand</title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="/employe">
            Vite & Gourmand | Employé
        </a>
    </div>
</nav>

<main class="container-fluid px-4 py-5">

    <a href="/employe"
       class="btn btn-outline-secondary mb-4">
        Retour au tableau de bord
    </a>

    <h1 class="h2 fw-bold mb-4">
        Modération des avis clients
    </h1>

    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success" role="alert">
            <?= e($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <form method="GET"
          action="/employe/avis"
          class="row g-3 mb-4">

        <div class="col-md-4">

            <label for="statut" class="form-label">
                Filtrer par statut
            </label>

            <select
                name="statut"
                id="statut"
                class="form-select"
            >

                <option value=""
                    <?= $statut === '' ? 'selected' : '' ?>>
                    Tous les avis
                </option>

                <?php foreach ($labels as $key => $label): ?>

                    <option
                        value="<?= e($key) ?>"
                        <?= $statut === $key ? 'selected' : '' ?>
                    >
                        <?= e($label) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-2 d-flex align-items-end">

            <button class="btn btn-primary">
                Filtrer
            </button>

        </div>

    </form>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive" tabindex="0" role="region" aria-label="Tableau avec défilement horizontal">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Client</th>
                            <th>Menu</th>
                            <th>Note</th>
                            <th>Commentaire</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($avis as $item): ?>

                        <tr>

                            <td>
                                <?= e($item['prenom']) ?>
                                <?= e($item['nom']) ?>
                            </td>

                            <td><?= e($item['menu_titre']) ?></td>

                            <td>

                                <span class="text-warning"
                                      aria-hidden="true">
                                    <?= str_repeat(
                                        '★',
                                        max(0, min(5, (int) $item['note']))
                                    ) ?>
                                </span>

                                <?= (int) $item['note'] ?>/5

                            </td>

                            <td>
                                <?= nl2br(e($item['commentaire'])) ?>
                            </td>

                            <td><?= e($item['date_creation']) ?></td>

                            <td>

                                <span class="badge text-bg-<?= e(
                                    $colors[$item['statut']] ?? 'secondary'
                                ) ?>">
                                    <?= e(
                                        $labels[$item['statut']]
                                        ?? $item['statut']
                                    ) ?>
                                </span>

                            </td>

                            <td>

                                <?php if ($item['statut'] === 'en_attente'): ?>

                                    <form
                                        method="POST"
                                        action="/employe/avis/<?= (int) $item['id'] ?>/moderation"
                                        class="d-flex flex-wrap gap-2"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($csrfToken) ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="statut"
                                            value="valide"
                                            class="btn btn-success btn-sm"
                                        >
                                            Valider
                                        </button>

                                        <button
                                            type="submit"
                                            name="statut"
                                            value="refuse"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Refuser
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="text-muted">
                                        Avis traité
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (!$avis): ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Aucun avis trouvé.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

</body>
</html>
