<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/controllers/HomeController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    default:
        http_response_code(404);
        echo '404 - Page introuvable';
        break;
}