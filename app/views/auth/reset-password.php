<?php declare(strict_types=1); ?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="referrer" content="no-referrer">

    <title>Nouveau mot de passe - Vite & Gourmand</title>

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
                        Nouveau mot de passe
                    </h1>

                    <?php if (!$valid): ?>

                        <div class="alert alert-danger"
                             role="alert">

                            Ce lien est invalide, expiré
                            ou a déjà été utilisé.

                        </div>

                        <a href="/mot-de-passe-oublie"
                           class="btn btn-success w-100">

                            Demander un nouveau lien

                        </a>

                    <?php else: ?>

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

                        <form
                            action="/reinitialiser-mot-de-passe"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(
                                    $csrfToken,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <input
                                type="hidden"
                                name="token"
                                value="<?= htmlspecialchars(
                                    $token,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <div class="mb-3">

                                <label for="mot_de_passe"
                                       class="form-label">

                                    Nouveau mot de passe

                                </label>

                                <input
                                    type="password"
                                    id="mot_de_passe"
                                    name="mot_de_passe"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="12"
                                    maxlength="72"
                                    aria-describedby="password-help"
                                    required
                                >

                                <div id="password-help"
                                     class="form-text">

                                    Au moins 12 caractères,
                                    une majuscule, une minuscule,
                                    un chiffre et un caractère
                                    spécial. Maximum 72 octets.

                                </div>

                            </div>

                            <div class="mb-4">

                                <label for="confirmation"
                                       class="form-label">

                                    Confirmer le mot de passe

                                </label>

                                <input
                                    type="password"
                                    id="confirmation"
                                    name="confirmation"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="12"
                                    maxlength="72"
                                    required
                                >

                            </div>

                            <button type="submit"
                                    class="btn btn-success w-100">

                                Modifier mon mot de passe

                            </button>

                        </form>

                    <?php endif; ?>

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