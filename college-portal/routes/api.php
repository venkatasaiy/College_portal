<?php
use App\Core\Router;

return function (Router $router) {
    $router->get('/api/health', function () {
        return json_encode(['status' => 'ok']);
    });
};
