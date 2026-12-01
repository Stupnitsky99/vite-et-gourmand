<?php

declare(strict_types=1);

function escapeReview(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$labels = [
    'en_attente' => 'En attente de modération',
    'valide' => 'Avis publié',
    'refuse' => 'Avis non publié'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= escapeReview($pageTitle) ?></title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            Vite &amp; Gourmand
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <a href="/commandes/<?= $orderId ?>"
               class="btn btn-outline-secondary mb-4">
                Retour à ma commande
            </a>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h1 class="h3 fw-bold mb-3">
                        Votre avis nous intéresse
                    </h1>

                    <p class="text-muted">
                        Menu :
                        <?= escapeReview($order['menu_titre']) ?>
                    </p>

                    <?php if ($existingReview): ?>

                        <div class="alert alert-info" role="status">
                            Votre avis a bien été enregistré.
                        </div>

                        <h2 class="h5">Mon avis</h2>

                        <p>
                            Note :
                            <?= (int) $existingReview['note'] ?>/5
                        </p>

                        <p>
                            <?= nl2br(escapeReview(
                                $existingReview['commentaire']
                            )) ?>
                        </p>

                        <p class="fw-bold">
                            Statut :
                            <?= escapeReview(
                                $labels[$existingReview['statut']]
                                ?? 'Inconnu'
                            ) ?>
                        </p>

                    <?php else: ?>

                        <p>
                            Partagez votre expérience avec notre équipe.
                            Votre avis sera soumis à modération
                            avant sa publication.
                        </p>

                        <form method="POST"
                              action="/commandes/<?= $orderId ?>/avis">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= escapeReview($csrfToken) ?>">

                            <fieldset class="mb-4">

                                <legend class="h6">
                                    Votre note
                                </legend>

                                <div class="d-flex flex-wrap gap-3">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <div class="form-check">

                                            <input
                                                class="form-check-input"
                                                type="radio"
                                                name="note"
                                                id="note-<?= $i ?>"
                                                value="<?= $i ?>"
                                                required
                                            >

                                            <label
                                                class="form-check-label"
                                                for="note-<?= $i ?>"
                                            >
                                                <?= $i ?>/5
                                            </label>

                                        </div>

                                    <?php endfor; ?>

                                </div>

                            </fieldset>

                            <div class="mb-4">

                                <label for="commentaire"
                                       class="form-label">
                                    Votre commentaire
                                </label>

                                <textarea
                                    name="commentaire"
                                    id="commentaire"
                                    class="form-control"
                                    rows="6"
                                    maxlength="2000"
                                    required
                                    aria-describedby="commentaire-aide"
                                ></textarea>

                                <div id="commentaire-aide"
                                     class="form-text">
                                    2000 caractères maximum.
                                    Ne communiquez pas de données personnelles.
                                </div>

                            </div>

                            <button type="submit"
                                    class="btn btn-success">
                                Envoyer mon avis
                            </button>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>