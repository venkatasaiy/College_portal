<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('ROUTES_PATH', BASE_PATH . '/routes');
define('STORAGE_PATH', BASE_PATH . '/storage');

// Autoloader for App\* namespaces
spl_autoload_register(function (string $className): void {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';
    $prefixLength = strlen($prefix);
    if (strncmp($prefix, $className, $prefixLength) !== 0) {
        return;
    }
    $relative = substr($className, $prefixLength);
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

$appConfig = require CONFIG_PATH . '/app.php';

if (!headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer-when-downgrade');
    header('X-XSS-Protection: 1; mode=block');
}

// Error reporting based on environment
if (!empty($appConfig['debug'])) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
}

date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

// Bootstrap session and CSRF
$session = App\Core\Session::init($appConfig['session'] ?? []);
$csrf = new App\Core\CSRF($appConfig['security']['csrf_token_key'] ?? '_csrf', $session);

// Router
$router = new App\Core\Router($appConfig);

// Load routes
$web = require ROUTES_PATH . '/web.php';
if (is_callable($web)) { $web($router); }
$api = require ROUTES_PATH . '/api.php';
if (is_callable($api)) { $api($router); }

// Dispatch
$router->dispatch();
