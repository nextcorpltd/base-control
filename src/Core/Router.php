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
            // Converte {param} em um grupo de captura regex (?P<param>[a-zA-Z0-9_.-]+) permitindo pontos para nomes de ficheiros
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<\1>[a-zA-Z0-9_.-]+)', $route['path']);
            // O caminho precisa dar match exatamente no padrão montado
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] === $method && preg_match($pattern, $path, $matches)) {
                $controllerClass = $route['handler'][0];
                $methodName = $route['handler'][1];
                
                // Filtra matches para manter apenas as chaves strings nomeadas (os parâmetros identificados)
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                
                $controller = new $controllerClass();
                $controller->$methodName(...array_values($params));
                return;
            }
        }

        // Se não encontrar nenhuma rota (404)
        http_response_code(404);
        echo "404 - Página não encontrada";
    }
}
