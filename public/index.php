<?php
session_start();

// Définir la constante BASE_PATH pour pointer vers la racine du projet
define('BASE_PATH', dirname(__DIR__) . '/');

// Inclure les fichiers nécessaires
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'controllers/AuthController.php';
require_once BASE_PATH . 'controllers/ProductController.php';
require_once BASE_PATH . 'controllers/CartController.php';
require_once BASE_PATH . 'controllers/OrderController.php';

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour vérifier si l'utilisateur est un administrateur
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Analyse de l'URL
$request = $_SERVER['REQUEST_URI'];
$request = str_replace('/ecommerce/public/', '', $request);

// Gestion des paramètres GET pour les routes avec ID
$parts = explode('?', $request);
$route = $parts[0];
$query = $_GET ?? [];

$controller = null;

// Routes protégées
$protectedRoutes = ['cart', 'checkout', 'admin/products', 'admin/products/create', 'admin/products/edit', 'admin/products/delete'];
$adminRoutes = ['admin/products', 'admin/products/create', 'admin/products/edit', 'admin/products/delete'];

switch ($route) {
    case '':
    case 'products':
        $controller = new ProductController();
        $controller->index();
        break;
    case 'products/show':
        $controller = new ProductController();
        $controller->show($query['id'] ?? 0);
        break;
    case 'cart':
        if (!isLoggedIn()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new CartController();
        $controller->index();
        break;
    case 'cart/add':
        $controller = new CartController();
        $controller->add();
        break;
    case 'cart/update':
        if (!isLoggedIn()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new CartController();
        $controller->update();
        break;
    case 'cart/remove':
        if (!isLoggedIn()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new CartController();
        $controller->remove();
        break;
    case 'checkout':
        if (!isLoggedIn()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new OrderController();
        $controller->checkout();
        break;
    case 'admin/products':
        if (!isAdmin()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new ProductController();
        $controller->adminIndex();
        break;
    case 'admin/products/create':
        if (!isAdmin()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new ProductController();
        $controller->create();
        break;
    case 'admin/products/edit':
        if (!isAdmin()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new ProductController();
        $controller->edit($query['id'] ?? 0);
        break;
    case 'admin/products/delete':
        if (!isAdmin()) {
            header('Location: /ecommerce/public/auth/login');
            exit;
        }
        $controller = new ProductController();
        $controller->delete();
        break;
    case 'auth/login':
        $controller = new AuthController();
        $controller->login();
        break;
    case 'auth/register':
        $controller = new AuthController();
        $controller->register();
        break;
    case 'auth/logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    default:
        http_response_code(404);
        require BASE_PATH . 'views/404.php';
        break;
}
?>