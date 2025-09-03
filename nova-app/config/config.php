<?php

// Custom autoloader for our application
spl_autoload_register(function ($class) {
    // Convert namespace to full file path
    $path = dirname(__DIR__) . '/' . str_replace('\\', '/', $class) . '.php';
    
    // If the file exists, require it
    if (file_exists($path)) {
        require_once $path;
    }
});

// Autoload if available
$vendorAutoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($vendorAutoload)) {
    require_once $vendorAutoload;
}

// Load environment
if (class_exists('Dotenv\\Dotenv')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
} else {
    $envPath = __DIR__ . '/../.env';
    if (file_exists($envPath)) {
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '#')) continue;
            $parts = explode('=', $line, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $val = trim($parts[1], " \t\n\r\0\x0B\"");
                $_ENV[$key] = $val;
            }
        }
    }
}

date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'UTC');

define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', $_ENV['APP_URL'] ?? '/');
