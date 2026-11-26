<?php

$e = static fn ($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

?>

<main class="container py-5">

    <h1 class="mb-4">Mon espace personnel</h1>

    <div class="row g-4">

        <div class="col-lg-4">

            <section class="card shadow-sm border-0">

                <div class="card-body">

                    <h2 class="h5">
                        Bonjour <?= $e($_SESSION['user_prenom'] ?? '') ?>
                    </h2>

                    <p class="text-muted">
                        Gérez votre compte et vos commandes.
                    </p>

                    <div class="d-grid gap-3">

                        <a href="/commandes"
                           class="btn btn-primary">

                            Mes commandes

                        </a>

                        <a href="/menus"
                           class="btn btn-outline-primary">

                            Découvrir les menus

                        </a>

                        <a href="/mot-de-passe-oublie"
                           class="btn btn-outline-secondary">

                            Réinitialiser mon mot de passe

                        </a>

                    </div>

                </div>

            </section>

        </div>

        <div class="col-lg-8">

            <section class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h2 class="h4 mb-4">
                        Mes informations personnelles
                    </h2>

                    <?php if ($success !== ''): ?>

                        <div class="alert alert-success" role="status">
                            <?= $e($success) ?>
                        </div>

                    <?php endif; ?>

                    <?php if ($errors): ?>

                        <div class="alert alert-danger" role="alert">

                            <ul class="mb-0">

                                <?php foreach ($errors as $error): ?>

                                    <li><?= $e($error) ?></li>

                                <?php endforeach; ?>

                            </ul>

                        </div>

                    <?php endif; ?>

                    <form action="/mon-compte" method="POST">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= $e($csrfToken) ?>">

                        <div class="row g-3">

                            <?php foreach ([
                                'nom' => ['Nom', 'text', 'family-name', 100],
                                'prenom' => ['Prénom', 'text', 'given-name', 100],
                                'email' => ['Adresse email', 'email', 'email', 150],
                                'telephone' => ['Téléphone', 'tel', 'tel', 20],
                                'adresse' => ['Adresse postale', 'text', 'street-address', 255]
                            ] as $field => $config): ?>

                                <div class="<?= $field === 'adresse'
                                    ? 'col-12' : 'col-md-6' ?>">

                                    <label for="<?= $field ?>"
                                           class="form-label">

                                        <?= $e($config[0]) ?>

                                    </label>

                                    <input
                                        type="<?= $config[1] ?>"
                                        id="<?= $field ?>"
                                        name="<?= $field ?>"
                                        class="form-control"
                                        autocomplete="<?= $config[2] ?>"
                                        maxlength="<?= $config[3] ?>"
                                        value="<?= $e($data[$field] ?? '') ?>"
                                        required
                                    >

                                </div>

                            <?php endforeach; ?>

                            <div class="col-12">

                                <label for="mot_de_passe_actuel"
                                       class="form-label">

                                    Mot de passe actuel

                                </label>

                                <input
                                    type="password"
                                    id="mot_de_passe_actuel"
                                    name="mot_de_passe_actuel"
                                    class="form-control"
                                    autocomplete="current-password"
                                    aria-describedby="current-password-help"
                                >

                                <div id="current-password-help"
                                     class="form-text">

                                    Obligatoire uniquement si vous
                                    modifiez votre adresse email.

                                </div>

                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-success mt-4">

                            Enregistrer mes modifications

                        </button>

                    </form>

                </div>

            </section>

        </div>

    </div>

</main>