<?php
declare(strict_types=1);

return [
    'app_name' => 'College Portal',
    'env' => getenv('APP_ENV') ?: 'development',
    'debug' => getenv('APP_DEBUG') ? filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOL) : true,
    'base_url' => getenv('APP_URL') ?: (((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')),
    'timezone' => getenv('APP_TIMEZONE') ?: 'UTC',

    'session' => [
        'name' => 'COLLEGE_PORTAL_SESSID',
        'cookie_lifetime' => 604800,
        'cookie_secure' => false,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ],

    'security' => [
        'csrf_token_key' => '_csrf',
        'password_algo' => PASSWORD_BCRYPT,
    ],
];
