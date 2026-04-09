<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function dispatch(string $uri, string $method): void
    {
        // Parse URI ignorando query strings
        $path = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                $controllerClass = $route['handler'][0];
                $methodName = $route['handler'][1];
                
                $controller = new $controllerClass();
                $controller->$methodName();
                return;
            }
        }

        // Se não encontrar nenhuma rota (404)
        http_response_code(404);
        echo "404 - Página não encontrada";
    }
}
