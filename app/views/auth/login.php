<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] =
        bin2hex(random_bytes(32));
}

$success = $_SESSION['registration_success']
    ?? $_SESSION['password_reset_success']
    ?? '';

unset($_SESSION['registration_success']);

unset($_SESSION['password_reset_success']);

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Connexion - Vite & Gourmand</title>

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
                        Connexion
                    </h1>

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

                    <form action="/login" method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['login_csrf_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <div class="mb-3">

                            <label for="email"
                                   class="form-label">

                                Adresse email

                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                autocomplete="email"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label for="mot_de_passe"
                                   class="form-label">

                                Mot de passe

                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="mot_de_passe"
                                name="mot_de_passe"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                        <div class="text-end mb-4">

                            <a href="/mot-de-passe-oublie">

                                Mot de passe oublié ?

                            </a>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            Se connecter

                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">

                        Pas encore de compte ?

                        <a href="/inscription">

                            Créer un compte

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</main>

</body>

</html>