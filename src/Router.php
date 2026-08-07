<?php
declare(strict_types=1);

namespace Talentia;

final class Router
{
    /** @var array<string,array<int,array{0:string,1:array}>> */
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, array $handler): void  { $this->routes['GET'][$path]  = $handler; }
    public function post(string $path, array $handler): void { $this->routes['POST'][$path] = $handler; }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri    = '/' . trim($uri, '/');
        if ($uri === '/') $uri = '/';

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $params = [];
            if ($this->match($pattern, $uri, $params)) {
                [$class, $action] = $handler;
                $controller = new $class();
                $controller->$action(...array_values($params));
                return;
            }
        }
        http_response_code(404);
        view('errors/404', ['title' => 'Not found']);
    }

    private function match(string $pattern, string $uri, array &$params): bool
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        if (preg_match($regex, $uri, $m)) {
            foreach ($m as $k => $v) {
                if (!is_int($k)) $params[$k] = $v;
            }
            return true;
        }
        return false;
    }
}
