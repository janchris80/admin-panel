<?php

namespace CoreOld;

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

        // Debug logging to local file
        $this->log("Router: Dispatching URL: '$url' with method: '$method'");
        $this->log("Router: Available routes: " . json_encode(array_keys($this->routes[$method] ?? [])));

        // Check if route exists
        if (isset($this->routes[$method][$url])) {
            $route = $this->routes[$method][$url];
            $this->log("Router: Exact match found for: '$url'");
            return $this->callController($route['controller'], $route['action']);
        }

        // Check for exact match with trailing slash
        if (isset($this->routes[$method]['/' . $url])) {
            $route = $this->routes[$method]['/' . $url];
            $this->log("Router: Trailing slash match found for: '$url'");
            return $this->callController($route['controller'], $route['action']);
        }

        // Check for dynamic routes with parameters
        $route = $this->findDynamicRoute($method, $url);
        if ($route) {
            $this->log("Router: Dynamic route found for: '$url' with params: " . json_encode($route['params']));
            return $this->callController($route['controller'], $route['action'], $route['params']);
        }

        // Also try with leading slash for dynamic routes
        $route = $this->findDynamicRoute($method, '/' . $url);
        if ($route) {
            $this->log("Router: Dynamic route found for '/$url' with params: " . json_encode($route['params']));
            return $this->callController($route['controller'], $route['action'], $route['params']);
        }

        $this->log("Router: No route found for: '$url'");
        return "404 Not Found";
    }

    private function findDynamicRoute(string $method, string $url): ?array
    {
        foreach ($this->routes[$method] ?? [] as $route => $routeData) {
            $pattern = $this->convertRouteToRegex($route);
            $this->log("Router: Checking route '$route' against pattern '$pattern' for URL '$url'");
            
            if (preg_match($pattern, $url, $matches)) {
                $params = array_slice($matches, 1); // Remove the full match
                $this->log("Router: Pattern matched! Params: " . json_encode($params));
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
        $finalPattern = '/^' . str_replace('/', '\/', $pattern) . '$/';
        $this->log("Router: Converting route '$route' to regex: '$finalPattern'");
        return $finalPattern;
    }

    private function callController($controller, string $action, array $params = []): string
    {
        if (is_string($controller)) {
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                if (method_exists($controllerInstance, $action)) {
                    // Convert string params to appropriate types
                    $typedParams = $this->convertParams($params);
                    $this->log("Router: Calling controller $controller::$action with params: " . json_encode($typedParams));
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

    private function log(string $message): void
    {
        //$logFile = __DIR__ . '/../debug.log';
        //$timestamp = date('Y-m-d H:i:s');
        //file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND | LOCK_EX);
    }
}
