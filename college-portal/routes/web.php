<?php
use App\Core\Router;

return function (Router $router) {
    $router->get('/', function () {
        ob_start();
        include APP_PATH . '/views/dashboard/home.php';
        return ob_get_clean();
    });

    $router->get('/login', function () {
        ob_start();
        include APP_PATH . '/views/auth/login.php';
        return ob_get_clean();
    });
};
