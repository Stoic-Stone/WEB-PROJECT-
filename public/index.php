<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use Core\Router;

// Simple Autoloader
spl_autoload_register(function($class) {
    // Check if class starts with Core\
    if (str_starts_with($class, 'Core\\')) {
        $file = str_replace('Core\\', '', $class) . '.php';
        $full_path = __DIR__ . '/../core/' . str_replace('\\', '/', $file);
        if (file_exists($full_path)) {
            require_once $full_path;
            return;
        }
    }
    
    // Default: Check in 'src'
    $file = str_replace('\\', '/', $class) . '.php';
    $full_path = __DIR__ . '/../src/' . $file;
    if (file_exists($full_path)) {
        require_once $full_path;
        return;
    }
});

// Start Session
session_start();

// FORCE PASSWORD UPDATE FOR DEBUGGING
try {
    $pdo = \Core\Database::getInstance()->getConnection();
    $hash = '$2y$12$24KihqT2W190UrBJL56VWuocRmhoMyJ4CDLdOq4h8Ah6Q5eddohXi';
    $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'")->execute([$hash]);
} catch (\Exception $e) {
    // ignore
}

// Define Base URL for the project
define('BASE_URL', str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']));

$router = new Router();

// Routes definition
$router->add('', ['controller' => 'HomeController', 'action' => 'index']);
$router->add('login', ['controller' => 'AuthController', 'action' => 'loginView']);
$router->add('login_submit', ['controller' => 'AuthController', 'action' => 'loginSubmit']);
$router->add('logout', ['controller' => 'AuthController', 'action' => 'logout']);

// Admin routes
$router->add('admin/dashboard', ['controller' => 'AdminController', 'action' => 'dashboard']);
$router->add('admin/users', ['controller' => 'AdminController', 'action' => 'listUsers']);
$router->add('admin/users/delete', ['controller' => 'AdminController', 'action' => 'deleteUser']);

// Product routes
$router->add('products', ['controller' => 'ProductController', 'action' => 'index']);
$router->add('products/add', ['controller' => 'ProductController', 'action' => 'add']);
$router->add('products/save', ['controller' => 'ProductController', 'action' => 'save']);
$router->add('products/delete', ['controller' => 'ProductController', 'action' => 'delete']);

// Sale routes
$router->add('sales', ['controller' => 'SalesController', 'action' => 'index']);
$router->add('sales/new', ['controller' => 'SalesController', 'action' => 'newSale']);
$router->add('sales/history', ['controller' => 'SalesController', 'action' => 'history']);
$router->add('sales/submit', ['controller' => 'SalesController', 'action' => 'submitSale']); // Added this

// Supplier routes
$router->add('supplier/inventory', ['controller' => 'SupplierController', 'action' => 'inventory']);

// Get the URL
$url = $_GET['url'] ?? '';

// Dispatch
$router->dispatch($url);
