<?php

namespace Core;

class Router
{
    private array $routes = [];

    // Track grouping state
    private string $currentPrefix = '';
    private array $currentMiddleware = [];

    /**
     * Group routes with optional prefix and middleware.
     *
     * @param array $options e.g. ['prefix' => 'auth', 'middleware' => [SomeMiddleware::class]]
     * @param callable $callback function (Router $router) { ... }
     */
    public function group(array $options, callable $callback): void
    {
        $oldPrefix = $this->currentPrefix;
        $oldMiddleware = $this->currentMiddleware;

        if (isset($options['prefix'])) {
            $this->currentPrefix .= '/' . trim($options['prefix'], '/');
        }

        if (isset($options['middleware'])) {
            $middleware = is_array($options['middleware']) ? $options['middleware'] : [$options['middleware']];
            $this->currentMiddleware = array_merge($this->currentMiddleware, $middleware);
        }

        $callback($this);
        $this->currentPrefix = $oldPrefix;
        $this->currentMiddleware = $oldMiddleware;
    }

    /* -----------------------------------------------------------------
       HTTP METHODS
    ----------------------------------------------------------------- */
    public function get(string $route, $controller, $action = 'index')
    {
        return $this->addRoute('GET', $route, $controller, $action);
    }

    public function post(string $route, $controller, $action = 'store')
    {
        return $this->addRoute('POST', $route, $controller, $action);
    }

    public function put(string $route, $controller, $action = 'update')
    {
        return $this->addRoute('PUT', $route, $controller, $action);
    }

    public function patch(string $route, $controller, $action = 'patch')
    {
        return $this->addRoute('PATCH', $route, $controller, $action);
    }

    public function delete(string $route, $controller, $action = 'destroy')
    {
        return $this->addRoute('DELETE', $route, $controller, $action);
    }

    /**
     * `destroy` is sometimes a separate method name in frameworks,
     * but it maps to the same HTTP DELETE verb.
     */
    public function destroy(string $route, $controller, $action = 'destroy')
    {
        return $this->delete($route, $controller, $action);
    }

    /**
     * Add the route to an internal array with prefix & group middleware.
     */
    private function addRoute(string $method, string $route, $controller, $action): self
    {
        $fullRoute = trim($this->currentPrefix . '/' . trim($route, '/'), '/');

        $this->routes[$method][$fullRoute] = [
            'controller' => $controller,
            'action' => $action,
            'middleware' => $this->currentMiddleware,
        ];
        return $this;
    }
    /**
     * Dispatch the request to the correct controller action
     */
    public function dispatch($url)
    {
        $url = $this->normalizeRoute($url);
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes[$method] as $routePattern => $routeInfo) {
            // Replace {id} with a regex that matches one or more digits
            $routePattern = preg_replace('/{(\w+)}/', '(?P<$1>[a-zA-Z0-9-_]+)', $routePattern);

            // Match the route pattern and extract dynamic parameters
            if (preg_match("#^$routePattern$#", $url, $matches)) {
                array_shift($matches); // Remove the full URL match

                // Create a new Request object
                $request = new Request($_POST);

                // Extract dynamic parameters from the URL (e.g., {id})
                $params = [];
                foreach ($matches as $key => $value) {
                    // Only include named parameters (ignore numeric keys)
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                // Define the $next closure to call the controller
                $next = function ($request) use ($routeInfo, $params) {
                    return $this->callController($routeInfo['controller'], $routeInfo['action'], $params, $request);
                };

                // Apply middleware in the order they were defined
                $middlewareStack = $routeInfo['middleware'];
                foreach ($middlewareStack as $middlewareClass) {
                    $middlewareInstance = new $middlewareClass();
                    $next = function ($request) use ($middlewareInstance, $next) {
                        return $middlewareInstance->handle($request, $next);
                    };
                }

                // Execute the middleware pipeline
                return $next($request);
            }
        }

        return "404 Not Found";
    }

    private function normalizeRoute(string $route): string
    {
        return trim($route, '/');
    }

    private function callController(string $controller, string $action, array $params, Request $request)
    {
        if (class_exists($controller)) {
            $controllerInstance = new $controller();

            if (method_exists($controllerInstance, $action)) {
                // Merge $params and $request into a single array in the correct order
                $args = array_values($params); // Ensure $params are passed as positional arguments
                $args[] = $request; // Append the $request object as the last argument

                return call_user_func_array([$controllerInstance, $action], $args);
            } else {
                return "Method $action not found in controller $controller.";
            }
        }
        return "Controller $controller not found.";
    }

}
