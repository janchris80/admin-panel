<?php

namespace Core;

class Router
{
    private array $routes = [];

    public function get(string $route, $controller, string $action = 'index'): self
    {
        $this->routes['GET'][$route] = [
            'controller' => $controller,
            'action' => $action
        ];
        return $this;
    }

    public function post(string $route, $controller, string $action = 'index'): self
    {
        $this->routes['POST'][$route] = [
            'controller' => $controller,
            'action' => $action
        ];
        return $this;
    }

    public function dispatch(string $url): string
    {
        $url = trim($url, '/');
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // If no URL, default to '/'
        if (empty($url)) {
            $url = '/';
        }

        // Check if route exists
        if (isset($this->routes[$method][$url])) {
            $route = $this->routes[$method][$url];
            return $this->callController($route['controller'], $route['action']);
        }

        // Check for exact match with trailing slash
        if (isset($this->routes[$method]['/' . $url])) {
            $route = $this->routes[$method]['/' . $url];
            return $this->callController($route['controller'], $route['action']);
        }

        // Check for dynamic routes with parameters
        $route = $this->findDynamicRoute($method, $url);
        if ($route) {
            return $this->callController($route['controller'], $route['action'], $route['params']);
        }

        return "404 Not Found";
    }

    private function findDynamicRoute(string $method, string $url): ?array
    {
        foreach ($this->routes[$method] ?? [] as $route => $routeData) {
            $pattern = $this->convertRouteToRegex($route);
            if (preg_match($pattern, $url, $matches)) {
                $params = array_slice($matches, 1); // Remove the full match
                return [
                    'controller' => $routeData['controller'],
                    'action' => $routeData['action'],
                    'params' => $params
                ];
            }
        }
        return null;
    }

    private function convertRouteToRegex(string $route): string
    {
        // Convert {id} to regex pattern
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route);
        return '/^' . str_replace('/', '\/', $pattern) . '$/';
    }

    private function callController($controller, string $action, array $params = []): string
    {
        if (is_string($controller)) {
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                if (method_exists($controllerInstance, $action)) {
                    // Convert string params to appropriate types
                    $typedParams = $this->convertParams($params);
                    return call_user_func_array([$controllerInstance, $action], $typedParams);
                }
                return "Method $action not found in controller $controller";
            }
            return "Controller $controller not found";
        }

        if (is_callable($controller)) {
            return call_user_func($controller);
        }

        return "Invalid controller";
    }

    private function convertParams(array $params): array
    {
        $converted = [];
        foreach ($params as $param) {
            // Try to convert to integer if it looks like a number
            if (is_numeric($param) && ctype_digit($param)) {
                $converted[] = (int) $param;
            } else {
                $converted[] = $param;
            }
        }
        return $converted;
    }
}
