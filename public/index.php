<?php

/**
 * Front Controller / Router
 *
 * All requests are routed through this file (see .htaccess).
 * A simple manual router maps URL paths + HTTP methods to controller actions.
 */

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProfileController;
use App\Controllers\TaskController;

// Determine the requested path (strip query string)
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Normalize trailing slash (except for root)
if ($uri !== '/' && str_ends_with($uri, '/')) {
    $uri = rtrim($uri, '/');
}

// Simple route table: 'METHOD /path' => [Controller, action]
$routes = [
    'GET /'               => [AuthController::class, 'showLogin'],

    // Authentication
    'GET /register'       => [AuthController::class, 'showRegister'],
    'POST /register'      => [AuthController::class, 'register'],
    'GET /login'          => [AuthController::class, 'showLogin'],
    'POST /login'         => [AuthController::class, 'login'],
    'POST /logout'        => [AuthController::class, 'logout'],

    // Dashboard
    'GET /dashboard'      => [DashboardController::class, 'index'],

    // Tasks
    'GET /tasks'          => [TaskController::class, 'index'],
    'GET /tasks/create'   => [TaskController::class, 'create'],
    'POST /tasks/create'  => [TaskController::class, 'store'],
    'GET /tasks/edit'     => [TaskController::class, 'edit'],
    'POST /tasks/update'  => [TaskController::class, 'update'],
    'POST /tasks/delete'  => [TaskController::class, 'delete'],

    // Profile
    'GET /profile'        => [ProfileController::class, 'show'],
    'POST /profile/update'=> [ProfileController::class, 'update'],
];

$key = $method . ' ' . $uri;

if (isset($routes[$key])) {
    [$controllerClass, $action] = $routes[$key];
    $controller = new $controllerClass();
    $controller->$action();
} else {
    http_response_code(404);
    require ROOT_PATH . '/app/views/errors/404.php';
}
