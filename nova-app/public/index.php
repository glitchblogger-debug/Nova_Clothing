<?php

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/ShopController.php';
require_once __DIR__ . '/../app/Controllers/CartController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

use Core\Router;

$router = new Router();

// Routes
$router->get('/', [App\Controllers\HomeController::class, 'index']);
$router->get('/shop', [App\Controllers\ShopController::class, 'index']);
$router->get('/cart', [App\Controllers\CartController::class, 'index']);
$router->get('/wishlist', [App\Controllers\CartController::class, 'wishlist']);
$router->get('/login', [App\Controllers\AuthController::class, 'login']);
$router->post('/login', [App\Controllers\AuthController::class, 'loginPost']);
$router->get('/register', [App\Controllers\AuthController::class, 'registerForm']);
$router->post('/register', [App\Controllers\AuthController::class, 'register']);

// Dispatch
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
