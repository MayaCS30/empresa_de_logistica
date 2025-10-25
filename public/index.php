<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';

// BASE_URL desde .env o valor por defecto
$baseUrl  = $_ENV['BASE_URL'] ?? getenv('BASE_URL') ?? 'http://localhost/envios_mc/public/';

// Normaliza el path base (parte después del dominio)
$parsed   = is_string($baseUrl) ? parse_url($baseUrl, PHP_URL_PATH) : null;
$basePath = rtrim($parsed ?: '/envios_mc/public/', '/');

// Request actual
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH) ?? '/';

// Quita el prefijo base del path
$path = preg_replace('#^' . preg_quote($basePath, '#') . '#', '', $path);
$path = '/' . ltrim($path ?: '/', '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';


// Tabla de rutas → [Controlador, método]
$routes = [
    // Home & Auth
    ['GET',  '/',               ['HomeController', 'index']],
    ['GET',  '/login',          ['HomeController', 'login']],
    ['POST', '/login',          ['HomeController', 'loginPost']],
    ['GET',  '/register',       ['HomeController', 'register']],
    ['POST', '/register',       ['HomeController', 'registerPost']],
    ['GET',  '/forgot',         ['HomeController', 'forgot']],
    ['POST', '/forgot',         ['HomeController', 'forgotPost']],
    ['GET',  '/logout',         ['HomeController', 'logout']],

    // Admin
    ['GET',  '/admin',          ['AdminController', 'dashboard']],

    // Customers
    ['GET',  '/customers',              ['CustomerController', 'index']],
    ['GET',  '/customers/create',       ['CustomerController', 'create']],
    ['POST', '/customers/store',        ['CustomerController', 'store']],
    ['GET',  '/customers/edit',         ['CustomerController', 'edit']],   // ?id=...
    ['POST', '/customers/update',       ['CustomerController', 'update']],
    ['POST', '/customers/delete',       ['CustomerController', 'delete']],

    // Drivers
    ['GET',  '/drivers',                ['DriversController', 'index']],
    ['GET',  '/drivers/create',         ['DriversController', 'create']],
    ['POST', '/drivers/store',          ['DriversController', 'store']],
    ['GET',  '/drivers/edit',           ['DriversController', 'edit']],
    ['POST', '/drivers/update',         ['DriversController', 'update']],
    ['POST', '/drivers/delete',         ['DriversController', 'delete']],

    // Vehicles
    ['GET',  '/vehicles',               ['VehiclesController', 'index']],
    ['GET',  '/vehicles/create',        ['VehiclesController', 'create']],
    ['POST', '/vehicles/store',         ['VehiclesController', 'store']],
    ['GET',  '/vehicles/edit',          ['VehiclesController', 'edit']],
    ['POST', '/vehicles/update',        ['VehiclesController', 'update']],
    ['POST', '/vehicles/delete',        ['VehiclesController', 'delete']],

    // Packages
    ['GET',  '/packages',               ['PackageController', 'index']],
    ['GET',  '/packages/create',        ['PackageController', 'create']],
    ['POST', '/packages/store',         ['PackageController', 'store']],
    ['GET',  '/packages/edit',          ['PackageController', 'edit']],
    ['POST', '/packages/update',        ['PackageController', 'update']],
    ['POST', '/packages/delete',        ['PackageController', 'delete']],

    // Shipments
    ['GET',  '/shipments',              ['ShipmentsController', 'index']],
    ['GET',  '/shipments/create',       ['ShipmentsController', 'create']],
    ['POST', '/shipments/store',        ['ShipmentsController', 'store']],
    ['GET',  '/shipments/edit',         ['ShipmentsController', 'edit']],
    ['POST', '/shipments/update',       ['ShipmentsController', 'update']],
    ['POST', '/shipments/delete',       ['ShipmentsController', 'delete']],
];

$found = false;
foreach ($routes as [$m, $r, $handler]) {
    if ($m === $method && rtrim($r,'/') === rtrim($path,'/')) {
        [$controller, $action] = $handler;
        if (!class_exists($controller)) { http_response_code(500); exit("Controlador $controller no encontrado"); }
        $c = new $controller();
        if (!method_exists($c, $action)) { http_response_code(500); exit("Acción $action no encontrada"); }
        $found = true;
        $c->$action();
        break;
    }
}
if (!$found) { http_response_code(404); echo 'Ruta no encontrada: ' . htmlspecialchars($path); }
