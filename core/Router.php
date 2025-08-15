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

        return "404 Not Found";
    }

    private function callController($controller, string $action): string
    {
        if (is_string($controller)) {
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                if (method_exists($controllerInstance, $action)) {
                    return $controllerInstance->$action();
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
}
