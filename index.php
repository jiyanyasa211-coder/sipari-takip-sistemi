<?php
// index.php
require_once 'config.php';
require_once 'core/Database.php';
require_once 'core/Controller.php';
require_once 'core/Router.php';

// Basit Autoloader
spl_autoload_register(function ($class_name) {
    $paths = ['controllers/', 'models/', 'core/'];
    foreach ($paths as $path) {
        $file = $path . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Router'ı Başlat
$router = new Router();

// Rotaları Tanımla
// Auth
$router->add('GET', '/login', 'AuthController', 'login');
$router->add('POST', '/login', 'AuthController', 'authenticate');
$router->add('GET', '/logout', 'AuthController', 'logout');

// Dashboard
$router->add('GET', '/', 'DashboardController', 'index');
$router->add('GET', '/dashboard', 'DashboardController', 'index');

// Orders
$router->add('GET', '/orders', 'OrderController', 'index');
$router->add('GET', '/orders/create', 'OrderController', 'create');
$router->add('POST', '/orders/store', 'OrderController', 'store');
$router->add('GET', '/orders/show', 'OrderController', 'show'); // ?id=1
$router->add('POST', '/orders/update_status', 'OrderController', 'updateStatus');

// Customers
$router->add('GET', '/customers', 'CustomerController', 'index');
$router->add('POST', '/customers/store', 'CustomerController', 'store');

// Couriers
$router->add('GET', '/couriers', 'CourierController', 'index');
$router->add('POST', '/couriers/store', 'CourierController', 'store');

// Reports
$router->add('GET', '/reports', 'ReportController', 'index');

// API (AJAX için)
$router->add('GET', '/api/customers/search', 'CustomerController', 'apiSearch');
$router->add('POST', '/api/orders/update_status', 'OrderController', 'apiUpdateStatus');

// İsteği İşle
$router->dispatch();
