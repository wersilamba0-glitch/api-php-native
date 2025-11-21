<?php
namespace Src;

class Router {
    private array $routes = [];

    public function add(string $method, string $path, callable|string $handler): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler
        ];
    }

    public function match(string $method, string $path): ?array {
        foreach ($this->routes as $route) {
            if ($route['method'] === strtoupper($method) && $route['path'] === $path) {
                return [$route['handler'], []];
            }
        }
        return null;
    }

    public function getRoutes(): array {
        return $this->routes;
    }
}
