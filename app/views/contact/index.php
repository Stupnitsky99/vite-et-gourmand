<?php declare(strict_types=1); ?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Contact - Vite & Gourmand</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h1 class="h2 text-center mb-3">
                        Contactez-nous
                    </h1>

                    <p class="text-secondary text-center mb-4">
                        Une question sur nos menus ou nos prestations ?
                        Notre équipe est à votre écoute.
                    </p>

                    <?php if ($success !== ''): ?>

                        <div class="alert alert-success"
                             role="status">

                            <?= htmlspecialchars(
                                $success,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>

                    <?php endif; ?>

                    <?php if ($error !== ''): ?>

                        <div class="alert alert-danger"
                             role="alert">

                            <?= htmlspecialchars(
                                $error,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>

                    <?php endif; ?>

                    <form action="/contact" method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $csrfToken,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <p class="small text-secondary">
                            Tous les champs sont obligatoires.
                        </p>

                        <div class="mb-3">

                            <label for="email"
                                   class="form-label">
                                Votre adresse email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                autocomplete="email"
                                maxlength="255"
                                value="<?= htmlspecialchars(
                                    $email,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label for="title"
                                   class="form-label">
                                Titre de votre demande
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                class="form-control"
                                minlength="3"
                                maxlength="150"
                                value="<?= htmlspecialchars(
                                    $title,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required
                            >

                        </div>

                        <div class="mb-4">

                            <label for="description"
                                   class="form-label">
                                Description de votre demande
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                rows="6"
                                minlength="10"
                                maxlength="5000"
                                aria-describedby="description-help"
                                required
                            ><?= htmlspecialchars(
                                $description,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?></textarea>

                            <div id="description-help"
                                 class="form-text">
                                Entre 10 et 5 000 caractères.
                            </div>

                        </div>

                        <p class="small text-secondary">

                            Votre adresse email sera utilisée
                            pour répondre à votre demande.

                        </p>

                        <button type="submit"
                                class="btn btn-success w-100">

                            Envoyer mon message

                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">

                        <a href="/">
                            Retour à l'accueil
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</main>

</body>

</html>