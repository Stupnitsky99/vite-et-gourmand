<?php

declare(strict_types=1);

// =====================================
// CHARGEMENT DES CONTROLEURS
// =====================================

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AccountController.php';
require_once __DIR__ . '/../app/controllers/PasswordResetController.php';
require_once __DIR__ . '/../app/controllers/ContactController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/LegalController.php';
require_once __DIR__ . '/../app/controllers/MenuController.php';
require_once __DIR__ . '/../app/controllers/OrderController.php';
require_once __DIR__ . '/../app/controllers/DeliveryController.php';
require_once __DIR__ . '/../app/controllers/EmployeeController.php';
require_once __DIR__ . '/../app/controllers/CatalogController.php';
require_once __DIR__ . '/../app/controllers/ManagementController.php';
require_once __DIR__ . '/../app/controllers/MenuImageController.php';
require_once __DIR__ . '/../app/controllers/ReviewController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/StatisticsController.php';

// =====================================
// RECUPERATION DE LA REQUETE
// =====================================

$uri = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$method = $_SERVER['REQUEST_METHOD'];

// =====================================
// SECURITE HTTP ET SESSIONS
// =====================================

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

if (session_status() === PHP_SESSION_NONE) {

    $isHttps = !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

if ($uri === '/inscription') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new AuthController();
    $controller->showRegister();
    exit;
}

if ($uri === '/mon-compte') {

    $controller = new AccountController();

    if ($method === 'GET') {
        $controller->index();
    } elseif ($method === 'POST') {
        $controller->update();
    } else {
        http_response_code(405);
        header('Allow: GET, POST');
    }

    exit;
}

// =====================================
// FORMULAIRE DE CONTACT
// =====================================

if ($uri === '/contact') {

    $controller = new ContactController();

    if ($method === 'GET') {

        $controller->index();

    } elseif ($method === 'POST') {

        $controller->send();

    } else {

        http_response_code(405);
        header('Allow: GET, POST');

    }

    exit;
}

// =====================================
// REINITIALISATION DU MOT DE PASSE
// =====================================

if ($uri === '/mot-de-passe-oublie') {

    $controller = new PasswordResetController();

    if ($method === 'GET') {

        $controller->forgot();

    } elseif ($method === 'POST') {

        $controller->send();

    } else {

        http_response_code(405);
        header('Allow: GET, POST');

    }

    exit;
}

if ($uri === '/reinitialiser-mot-de-passe') {

    $controller = new PasswordResetController();

    if ($method === 'GET') {

        $controller->showReset();

    } elseif ($method === 'POST') {

        $controller->reset();

    } else {

        http_response_code(405);
        header('Allow: GET, POST');

    }

    exit;
}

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
    '#^/(employe/)?commandes/([1-9][0-9]*)/modifier$#',
    $uri,
    $matches
)) {
    $controller = new OrderController();
    $orderId = (int) $matches[2];
    $staff = $matches[1] === 'employe/';

    if ($method === 'GET') {
        // Afficher le formulaire de modification.
        $controller->edit($orderId, $staff);

    } elseif ($method === 'POST') {
        // Enregistrer les modifications.
        $controller->update($orderId, $staff);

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
// GESTION DU CATALOGUE EMPLOYE
// =====================================

if (preg_match(
    '#^/employe/(menus|plats)(?:/(creer|([1-9][0-9]*)/(modifier|supprimer)))?$#',
    $uri,
    $matches
)) {
    $controller = new CatalogController();

    $resource = $matches[1];
    $action = $matches[2] ?? '';
    $id = isset($matches[3]) && $matches[3] !== ''
        ? (int) $matches[3]
        : null;

    $operation = $matches[4] ?? '';

    // Liste des menus ou des plats.

    if ($action === '') {
        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit;
        }

        if ($resource === 'menus') {
            $controller->menus();
        } else {
            $controller->plats();
        }

        exit;
    }

    // Création ou modification.

    if ($action === 'creer' || $operation === 'modifier') {
        if ($method === 'GET') {
            if ($resource === 'menus') {
                $controller->menuForm($id);
            } else {
                $controller->platForm($id);
            }

        } elseif ($method === 'POST') {
            if ($resource === 'menus') {
                $controller->saveMenu($id);
            } else {
                $controller->savePlat($id);
            }

        } else {
            http_response_code(405);
            header('Allow: GET, POST');
        }

        exit;
    }

    // Suppression.

    if ($operation === 'supprimer') {
        if ($method !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit;
        }

        if ($resource === 'menus') {
            $controller->deleteMenu($id);
        } else {
            $controller->deletePlat($id);
        }

        exit;
    }
}


// =====================================
// GESTION DES HORAIRES
// =====================================

if ($uri === '/employe/horaires') {

    $controller = new ManagementController();

    if ($method === 'GET') {
        $controller->horaires();

    } elseif ($method === 'POST') {
        $controller->saveHoraires();

    } else {
        http_response_code(405);
        header('Allow: GET, POST');
    }

    exit;
}

// =====================================
// GESTION DES AVIS
// =====================================

if ($uri === '/employe/avis') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new ManagementController();
    $controller->avis();
    exit;
}

if (preg_match(
    '#^/employe/avis/([1-9][0-9]*)/moderation$#',
    $uri,
    $matches
)) {
    if ($method !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }

    $controller = new ManagementController();
    $controller->moderateAvis((int) $matches[1]);
    exit;
}


// =====================================
// GESTION DES IMAGES DES MENUS
// =====================================

if (preg_match(
    '#^/employe/menus/([1-9][0-9]*)/images$#',
    $uri,
    $matches
)) {
    $controller = new MenuImageController();

    $menuId = (int) $matches[1];

    if ($method === 'GET') {

        $controller->index($menuId);

    } elseif ($method === 'POST') {

        $controller->upload($menuId);

    } else {

        http_response_code(405);

        header('Allow: GET, POST');
    }

    exit;
}

if (preg_match(
    '#^/employe/menus/([1-9][0-9]*)/images/([1-9][0-9]*)/supprimer$#',
    $uri,
    $matches
)) {
    if ($method !== 'POST') {

        http_response_code(405);

        header('Allow: POST');

        exit;
    }

    $controller = new MenuImageController();

    $controller->delete(
        (int) $matches[1],
        (int) $matches[2]
    );

    exit;
}

// =====================================
// AVIS CLIENTS
// =====================================

if (preg_match(
    '#^/commandes/([1-9][0-9]*)/avis$#',
    $uri,
    $matches
)) {
    $controller = new ReviewController();

    $orderId = (int) $matches[1];

    if ($method === 'GET') {

        $controller->create($orderId);

    } elseif ($method === 'POST') {

        $controller->store($orderId);

    } else {

        http_response_code(405);
        header('Allow: GET, POST');

    }

    exit;
}

// =====================================
// ESPACE ADMINISTRATEUR
// =====================================

if ($uri === '/admin') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new AdminController();
    $controller->index();

    exit;
}

// =====================================
// LISTE DES EMPLOYES
// =====================================

if ($uri === '/admin/employes') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new AdminController();
    $controller->employees();

    exit;
}

// =====================================
// CREATION D'UN EMPLOYE
// =====================================

if ($uri === '/admin/employes/creer') {

    $controller = new AdminController();

    if ($method === 'GET') {

        $controller->createEmployee();

    } elseif ($method === 'POST') {

        $controller->storeEmployee();

    } else {

        http_response_code(405);
        header('Allow: GET, POST');

    }

    exit;
}

// =====================================
// ACTIVATION / DESACTIVATION EMPLOYE
// =====================================

if (preg_match(
    '#^/admin/employes/([1-9][0-9]*)/statut$#',
    $uri,
    $matches
)) {

    if ($method !== 'POST') {

        http_response_code(405);
        header('Allow: POST');

        exit;
    }

    $controller = new AdminController();

    $controller->updateEmployeeStatus(
        (int) $matches[1]
    );

    exit;
}

// =====================================
// STATISTIQUES MONGODB
// =====================================

if ($uri === '/admin/statistiques') {

    if ($method !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    $controller = new StatisticsController();
    $controller->index();

    exit;
}


// =====================================
// ROUTES PRINCIPALES
// =====================================

switch ($uri) {

    case '/mentions-legales':

        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            break;
        }

        $controller = new LegalController();
        $controller->mentionsLegales();
        break;

    case '/cgv':

        if ($method !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            break;
        }

        $controller = new LegalController();
        $controller->cgv();
        break;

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
