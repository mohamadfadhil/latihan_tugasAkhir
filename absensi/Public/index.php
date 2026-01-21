<?php
session_start();

// Define base path
define('BASE_PATH', dirname(__DIR__));

// Autoload Controllers & Models
function autoloadControllers($className) {
    $paths = [
        BASE_PATH . '/App/Controllers/' . $className . '.php',
        BASE_PATH . '/App/Models/' . $className . '.php'
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
}
spl_autoload_register('autoloadControllers');


spl_autoload_register('autoloadControllers');

// Routing
$page = $_GET['page'] ?? 'login';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($page) {
    case 'login':
        $controller = new LoginController();
        if ($action == 'login') {
            $controller->login();
        } elseif ($action == 'logout') {
            $controller->logout();
        } else {
            $controller->index();
        }
        break;
        
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;
        
    case 'users':
        $controller = new UserController();
        if ($action == 'create') {
            $controller->create();
        } elseif ($action == 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action == 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
        
    case 'absensi':
        $controller = new AbsensiController();
        if ($action == 'create') {
            $controller->create();
        } elseif ($action == 'edit' && $id) {
            $controller->edit($id);
        } elseif ($action == 'delete' && $id) {
            $controller->delete($id);
        } else {
            $controller->index();
        }
        break;
        
    default:
        header('Location: index.php?page=login');
        exit();
}
?>