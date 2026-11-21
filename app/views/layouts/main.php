
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'Vite & Gourmand') ?></title>

    <!-- Bootstrap 5 local -->
    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                Vite & Gourmand
            </a>
        </div>
    </nav>

    <!-- Contenu de la page -->
    <?= $content ?>

    <!-- Pied de page -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">
            &copy; <?= date('Y') ?> Vite & Gourmand
        </p>
    </footer>

    <!-- Bootstrap 5 JavaScript local -->
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
