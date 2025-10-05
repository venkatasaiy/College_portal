<?php
namespace App\Core;

declare(strict_types=1);

class Router
{
    private array $routes = [];
    private array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function get(string $path, callable $handler): void
    {
        $this->map('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->map('POST', $path, $handler);
    }

    public function any(string $path, callable $handler): void
    {
        $this->map('ANY', $path, $handler);
    }

    private function map(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => rtrim($path, '/') ?: '/',
            'handler' => $handler,
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = rtrim($uri, '/') ?: '/';

        foreach ($this->routes as $route) {
            if ($route['path'] === $uri && ($route['method'] === $method || $route['method'] === 'ANY')) {
                echo call_user_func($route['handler']);
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}
