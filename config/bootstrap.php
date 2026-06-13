<?php

/**
 * Application bootstrap.
 *
 * - Registers a simple autoloader for the App\ namespace
 * - Starts the session
 * - Loads configuration files
 */

define('ROOT_PATH', dirname(__DIR__));

// Simple PSR-4 style autoloader: App\Models\User -> app/models/User.php
spl_autoload_register(function (string $class) {
    $prefixes = [
        'App\\Config\\'      => ROOT_PATH . '/config/',
        'App\\Controllers\\' => ROOT_PATH . '/app/controllers/',
        'App\\Models\\'      => ROOT_PATH . '/app/models/',
        'App\\Core\\'        => ROOT_PATH . '/app/core/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// Load configuration
$appConfig = require ROOT_PATH . '/config/app.php';

// Configure and start session securely
session_name($appConfig['session_name']);
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// Basic error display setting based on environment
if ($appConfig['env'] === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
