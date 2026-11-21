<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/MenuController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Routes d'authentification
if (in_array($uri, ['/register', '/login', '/logout'], true)) {
    $authController = new AuthController();

    if ($uri === '/register' && $method === 'POST') {
        $authController->register();
    } elseif ($uri === '/login' && $method === 'POST') {
        $authController->login();
    } elseif ($uri === '/logout' && $method === 'POST') {
        $authController->logout();
    } else {
        http_response_code(405);
        header('Allow: POST');
        echo 'Méthode non autorisée.';
    }

    exit;
}


 // Route de détail d'un menu
if (preg_match('#^/menus/([1-9][0-9]*)$#', $uri, $matches)) {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo 'Méthode non autorisée.';
        exit;
    }

    $controller = new MenuController();
    $controller->show((int) $matches[1]);
    exit;
}


// Routes principales
switch ($uri) {
    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/menus':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            echo 'Méthode non autorisée.';
            break;
        }

        $controller = new MenuController();
        $controller->index();
        break;

    default:
        http_response_code(404);
        echo '404 - Page introuvable';
        break;
}
