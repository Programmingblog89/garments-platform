<?php
// core/Router.php
namespace Core;

class Router {
    private array $routes = [];

    public function get(string $uri, string $controller): void {
        $this->routes[] = ['method' => 'GET', 'uri' => $uri, 'controller' => $controller];
    }

    public function post(string $uri, string $controller): void {
        $this->routes[] = ['method' => 'POST', 'uri' => $uri, 'controller' => $controller];
    }

    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $baseFolder = defined('BASE_FOLDER') ? BASE_FOLDER : '';

        if ($baseFolder && str_starts_with($requestUri, $baseFolder)) {
            $requestUri = substr($requestUri, strlen($baseFolder));
        }

        $requestUri = '/' . ltrim($requestUri, '/');
        if ($requestUri !== '/') {
            $requestUri = rtrim($requestUri, '/');
        }

        foreach ($this->routes as $route) {
            $pattern = $this->toRegex($route['uri']);
            if ($route['method'] === $requestMethod &&
                preg_match($pattern, $requestUri, $matches)) {
                array_shift($matches);
                $this->callController($route['controller'], $matches);
                return;
            }
        }

        http_response_code(404);
        require \BASE_PATH . '/views/errors/404.php';
    }

    private function toRegex(string $uri): string {
        $uri = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_.-]+)', $uri);
        return '#^' . $uri . '$#';
    }

    private function callController(string $controller, array $params = []): void {
        [$class, $method] = explode('@', $controller);

        // Always prefix Controllers\ 
        // Admin\MasterAuthController → Controllers\Admin\MasterAuthController
        $fqn = 'Controllers\\' . $class;

        if (!class_exists($fqn)) {
            throw new \Exception("Controller not found: $fqn — file should be at controllers/" . str_replace('\\', '/', $class) . ".php");
        }

        $instance = new $fqn();

        if (!method_exists($instance, $method)) {
            throw new \Exception("Method '$method' not found in $fqn");
        }

        call_user_func_array([$instance, $method], $params);
    }
}