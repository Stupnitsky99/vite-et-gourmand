<?php

$e = static fn ($value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

?>

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h1 class="h3 text-center mb-4">
                        Créer un compte
                    </h1>

                    <?php if ($errors): ?>

                        <div class="alert alert-danger" role="alert">

                            <ul class="mb-0">

                                <?php foreach ($errors as $error): ?>

                                    <li><?= $e($error) ?></li>

                                <?php endforeach; ?>

                            </ul>

                        </div>

                    <?php endif; ?>

                    <form action="/register" method="POST">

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

                                <label for="mot_de_passe"
                                       class="form-label">
                                    Mot de passe
                                </label>

                                <input type="password"
                                       id="mot_de_passe"
                                       name="mot_de_passe"
                                       class="form-control"
                                       minlength="12"
                                       maxlength="72"
                                       autocomplete="new-password"
                                       aria-describedby="password-help"
                                       required>

                                <div id="password-help"
                                     class="form-text">

                                    Au moins 12 caractères, une majuscule,
                                    une minuscule, un chiffre et un
                                    caractère spécial.

                                </div>

                            </div>

                            <div class="col-12">

                                <label for="confirmation"
                                       class="form-label">

                                    Confirmer le mot de passe

                                </label>

                                <input type="password"
                                       id="confirmation"
                                       name="confirmation"
                                       class="form-control"
                                       autocomplete="new-password"
                                       minlength="12"
                                       maxlength="72"
                                       required>

                            </div>

                        </div>

                        <p class="small text-muted mt-4">

                            Consultez nos
                            <a href="/mentions-legales">
                                informations relatives aux données personnelles
                            </a>.

                        </p>

                        <button type="submit"
                                class="btn btn-success w-100">

                            Créer mon compte

                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">

                        Déjà inscrit ?

                        <a href="/connexion">Se connecter</a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</main>