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

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Vite &amp; Gourmand</title>

    <link href="/assets/bootstrap/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid px-4">

        <a class="navbar-brand" href="/admin">
            Vite &amp; Gourmand | Administration
        </a>

    </div>

</nav>

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <a href="/admin/employes"
               class="btn btn-outline-secondary mb-4">
                Retour aux employés
            </a>

            <section class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h1 class="h3 fw-bold mb-3">
                        Créer un compte employé
                    </h1>

                    <p class="text-muted">
                        Renseignez les informations
                        de votre nouveau collaborateur.
                    </p>

                    <?php if ($errors): ?>

                        <div class="alert alert-danger" role="alert">

                            <h2 class="h6 fw-bold">
                                Veuillez corriger les erreurs suivantes :
                            </h2>

                            <ul class="mb-0">

                                <?php foreach ($errors as $error): ?>

                                    <li><?= e($error) ?></li>

                                <?php endforeach; ?>

                            </ul>

                        </div>

                    <?php endif; ?>

                    <form method="POST"
                          action="/admin/employes/creer">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($csrfToken) ?>"
                        >

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="nom" class="form-label">
                                    Nom *
                                </label>

                                <input
                                    type="text"
                                    id="nom"
                                    name="nom"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= e($data['nom']) ?>"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label for="prenom" class="form-label">
                                    Prénom *
                                </label>

                                <input
                                    type="text"
                                    id="prenom"
                                    name="prenom"
                                    class="form-control"
                                    maxlength="100"
                                    value="<?= e($data['prenom']) ?>"
                                    required
                                >

                            </div>

                            <div class="col-12">

                                <label for="email" class="form-label">
                                    Adresse email *
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    maxlength="255"
                                    value="<?= e($data['email']) ?>"
                                    autocomplete="off"
                                    required
                                >

                            </div>

                            <div class="col-12">

                                <label
                                    for="mot_de_passe"
                                    class="form-label"
                                >
                                    Mot de passe *
                                </label>

                                <input
                                    type="password"
                                    id="mot_de_passe"
                                    name="mot_de_passe"
                                    class="form-control"
                                    minlength="12"
                                    maxlength="72"
                                    autocomplete="new-password"
                                    aria-describedby="passwordHelp"
                                    required
                                >

                                <div id="passwordHelp"
                                     class="form-text">

                                    12 caractères minimum,
                                    72 octets maximum,
                                    une majuscule,
                                    une minuscule,
                                    un chiffre
                                    et un caractère spécial.

                                </div>

                            </div>

                            <div class="col-12">

                                <label
                                    for="confirmation"
                                    class="form-label"
                                >
                                    Confirmer le mot de passe *
                                </label>

                                <input
                                    type="password"
                                    id="confirmation"
                                    name="confirmation"
                                    class="form-control"
                                    minlength="12"
                                    maxlength="72"
                                    autocomplete="new-password"
                                    required
                                >

                            </div>

                            <div class="col-12">

                                <div class="alert alert-info">

                                    Le compte sera créé avec le rôle
                                    <strong>Employé</strong>
                                    et sera actif immédiatement.

                                </div>

                            </div>

                            <div class="col-12 d-flex flex-wrap gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >
                                    Créer le compte
                                </button>

                                <a href="/admin/employes"
                                   class="btn btn-outline-secondary">
                                    Annuler
                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </section>

        </div>

    </div>

</main>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>