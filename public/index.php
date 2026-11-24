<?php

declare(strict_types=1);

// =====================================
// CHARGEMENT DES CONTROLEURS
// =====================================

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/MenuController.php';
require_once __DIR__ . '/../app/controllers/OrderController.php';
require_once __DIR__ . '/../app/controllers/DeliveryController.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php';

// =====================================
// RECUPERATION DE LA REQUETE
// =====================================

$uri = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$method = $_SERVER['REQUEST_METHOD'];

// =====================================
// PAGE DE CONNEXION
// =====================================

if ($uri === '/connexion') {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo 'Méthode non autorisée.';
        exit;
    }

    $controller = new AuthController();
    $controller->showLogin();
    exit;
}

// =====================================
// AUTHENTIFICATION
// =====================================

if (in_array(
    $uri,
    ['/register', '/login', '/logout'],
    true
)) {
    $controller = new AuthController();

    if ($uri === '/register' && $method === 'POST') {
        $controller->register();

    } elseif ($uri === '/login' && $method === 'POST') {
        $controller->login();

    } elseif ($uri === '/logout' && $method === 'POST') {
        $controller->logout();

    } else {
        http_response_code(405);
        header('Allow: POST');
        echo 'Méthode non autorisée.';
    }

    exit;
}

// =====================================
// API : DEVIS DE LIVRAISON
// =====================================

if ($uri === '/api/livraison/devis') {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => 'Méthode non autorisée.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $controller = new DeliveryController();
    $controller->quote();
    exit;
}

// =====================================
// DETAIL D'UN MENU
// =====================================

if (preg_match(
    '#^/menus/([1-9][0-9]*)$#',
    $uri,
    $matches
)) {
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

// =====================================
// FORMULAIRE DE COMMANDE
// =====================================

if (preg_match(
    '#^/menus/([1-9][0-9]*)/commander$#',
    $uri,
    $matches
)) {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo 'Méthode non autorisée.';
        exit;
    }

    $controller = new OrderController();
    $controller->create((int) $matches[1]);
    exit;
}

// =====================================
// LISTE ET CREATION DES COMMANDES
// =====================================

if ($uri === '/commandes') {
    $controller = new OrderController();

    if ($method === 'GET') {
        $controller->index();

    } elseif ($method === 'POST') {
        $controller->store();

    } else {
        http_response_code(405);
        header('Allow: GET, POST');
        echo 'Méthode non autorisée.';
    }

    exit;
}

// =====================================
// MODIFICATION D'UNE COMMANDE
// =====================================

if (preg_match(
    '#^/commandes/([1-9][0-9]*)/modifier$#',
    $uri,
    $matches
)) {
    $controller = new OrderController();
    $orderId = (int) $matches[1];

    if ($method === 'GET') {
        // Afficher le formulaire de modification.
        $controller->edit($orderId);

    } elseif ($method === 'POST') {
        // Enregistrer les modifications.
        $controller->update($orderId);

    } else {
        http_response_code(405);
        header('Allow: GET, POST');
        echo 'Méthode non autorisée.';
    }

    exit;
}

// =====================================
// ANNULATION D'UNE COMMANDE
// =====================================

if (preg_match(
    '#^/commandes/([1-9][0-9]*)/annuler$#',
    $uri,
    $matches
)) {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        echo 'Méthode non autorisée.';
        exit;
    }

    $controller = new OrderController();
    $controller->cancel((int) $matches[1]);
    exit;
}

// =====================================
// DETAIL D'UNE COMMANDE
// =====================================

if (preg_match(
    '#^/commandes/([1-9][0-9]*)$#',
    $uri,
    $matches
)) {
    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        echo 'Méthode non autorisée.';
        exit;
    }

    $controller = new OrderController();
    $controller->show((int) $matches[1]);
    exit;
}

// =====================================
// ESPACE EMPLOYE
// =====================================

if ($uri === '/employe') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new EmployeeController();
    $controller->index();
    exit;
}

if (preg_match(
    '#^/employe/commandes/([1-9][0-9]*)/statut$#',
    $uri,
    $matches
)) {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }

    $controller = new EmployeeController();
    $controller->updateStatus((int) $matches[1]);
    exit;
}

if (preg_match(
    '#^/employe/commandes/([1-9][0-9]*)/annuler$#',
    $uri,
    $matches
)) {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }

    $controller = new EmployeeController();
    $controller->cancel((int) $matches[1]);
    exit;
}

// =====================================
// ROUTES PRINCIPALES
// =====================================

switch ($uri) {
    case '/':
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            echo 'Méthode non autorisée.';
            break;
        }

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
