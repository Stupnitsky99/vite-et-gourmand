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

$menuId = (int) $menu['id'];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?> - Vite & Gourmand</title>

    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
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

<main class="container py-5">

    <a href="/employe/menus"
       class="btn btn-outline-secondary mb-4">
        Retour aux menus
    </a>

    <h1 class="h2 fw-bold">
        Gestion des images
    </h1>

    <p class="text-muted mb-4">
        Menu : <?= e($menu['titre']) ?>
    </p>

    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert alert-success" role="alert">
            <?= e($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert alert-danger" role="alert">
            <?= e($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <!-- Ajout d'une image -->

    <section class="card shadow-sm border-0 mb-5">

        <div class="card-body p-4">

            <h2 class="h4 mb-4">
                Ajouter une image
            </h2>

            <form
                method="POST"
                action="/employe/menus/<?= $menuId ?>/images"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($csrfToken) ?>"
                >

                <div class="mb-3">

                    <label for="image" class="form-label">
                        Sélectionner une image *
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >

                    <div class="form-text">
                        JPEG, PNG ou WebP. Maximum 5 Mo.
                    </div>

                </div>

                <div class="mb-3">

                    <label for="texte_alternatif"
                           class="form-label">
                        Texte alternatif *
                    </label>

                    <input
                        type="text"
                        id="texte_alternatif"
                        name="texte_alternatif"
                        class="form-control"
                        maxlength="255"
                        placeholder="Exemple : Assiette de saumon et légumes"
                        required
                    >

                    <div class="form-text">
                        Décrivez le contenu de l'image
                        pour les personnes malvoyantes.
                    </div>

                </div>

                <div class="mb-3">

                    <img
                        id="image-preview"
                        class="img-fluid rounded d-none"
                        style="max-height: 250px;"
                        alt="Aperçu de l'image sélectionnée"
                    >

                </div>

                <button type="submit"
                        class="btn btn-success">
                    Ajouter l'image
                </button>

            </form>

        </div>

    </section>

    <!-- Galerie des images -->

    <section>

        <h2 class="h4 mb-4">
            Images du menu (<?= count($images) ?>)
        </h2>

        <?php if (empty($images)): ?>

            <div class="alert alert-info">
                Aucune image enregistrée pour ce menu.
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($images as $image): ?>

                    <div class="col-md-6 col-lg-4">

                        <article class="card h-100 shadow-sm">

                            <img
                                src="<?= e($image['chemin']) ?>"
                                alt="<?= e($image['texte_alternatif']) ?>"
                                class="card-img-top"
                                style="height: 220px; object-fit: cover;"
                                loading="lazy"
                            >

                            <div class="card-body">

                                <p class="small text-muted">
                                    Texte alternatif :
                                </p>

                                <p>
                                    <?= e($image['texte_alternatif']) ?>
                                </p>

                            </div>

                            <div class="card-footer bg-white">

                                <form
                                    method="POST"
                                    action="/employe/menus/<?= $menuId ?>/images/<?= (int) $image['id'] ?>/supprimer"
                                    onsubmit="return confirm('Supprimer cette image ?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e($csrfToken) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger w-100"
                                    >
                                        Supprimer
                                    </button>

                                </form>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<script>

const imageInput = document.getElementById('image');
const preview = document.getElementById('image-preview');

let previewUrl = null;

imageInput.addEventListener('change', function () {

    if (previewUrl !== null) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
    }

    preview.classList.add('d-none');
    preview.removeAttribute('src');

    const file = this.files[0];

    if (!file) {
        return;
    }

    if (![
        'image/jpeg',
        'image/png',
        'image/webp'
    ].includes(file.type)) {

        alert('Format non autorisé.');

        this.value = '';

        return;
    }

    if (file.size > 5 * 1024 * 1024) {

        alert('La taille maximale est de 5 Mo.');

        this.value = '';

        return;
    }

    previewUrl = URL.createObjectURL(file);

    preview.src = previewUrl;

    preview.classList.remove('d-none');
});

</script>

<script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
