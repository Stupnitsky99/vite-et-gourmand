<?php declare(strict_types=1); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Mot de passe oublié - Vite & Gourmand</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6 col-lg-5">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h1 class="h3 text-center mb-4">
                        Mot de passe oublié
                    </h1>

                    <p class="text-secondary">
                        Saisissez votre adresse email pour
                        recevoir un lien de réinitialisation.
                    </p>

                    <?php if ($message !== ''): ?>

                        <div class="alert alert-success"
                             role="status">

                            <?= htmlspecialchars(
                                $message,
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

                    <form action="/mot-de-passe-oublie"
                          method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $csrfToken,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <div class="mb-4">

                            <label for="email"
                                   class="form-label">
                                Adresse email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                autocomplete="email"
                                maxlength="255"
                                required
                            >

                        </div>

                        <button type="submit"
                                class="btn btn-success w-100">

                            Envoyer le lien

                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">

                        <a href="/connexion">
                            Retour à la connexion
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</main>

</body>

</html>