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

        // Update prefix
        if (isset($options['prefix'])) {
            // Combine existing prefix with new
            $this->currentPrefix .= '/' . trim($options['prefix'], '/');
        }

        // Merge new middleware with existing
        if (isset($options['middleware'])) {
            // Ensure middleware is always an array
            $middleware = is_array($options['middleware']) ? $options['middleware'] : [$options['middleware']];
            $this->currentMiddleware = array_merge($this->currentMiddleware, $middleware);
        }

        // Execute the callback
        $callback($this);

        // Restore old state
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
        // Combine group prefix with the route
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
            if (preg_match("#^$routePattern$#", $url, $matches)) {
                array_shift($matches); // Remove the full URL match

                // Create a new Request object
                $request = new Request($_POST); // Adjust as needed based on your request handling

                // Define the $next closure
                $next = function ($request) use ($routeInfo, $matches) {
                    return $this->callController($routeInfo['controller'], $routeInfo['action'], $matches, $request);
                };

                // Handle middleware in reverse order (if multiple middleware are applied)
                $middlewareStack = $routeInfo['middleware'];
                while ($middleware = array_pop($middlewareStack)) {
                    $middlewareInstance = new $middleware();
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

    /**
     * Normalize route by removing trailing slashes and leading slashes
     */
    private function normalizeRoute(string $route): string {
        return trim($route, '/');
    }


    /**
     * Handle controller and action with dependency injection
     */
    private function callController(string $controller, string $action, array $params, Request $request)
    {
        if (class_exists($controller)) {
            $controllerInstance = new $controller();

            if (method_exists($controllerInstance, $action)) {
                // Pass the Request object as the last argument
                return call_user_func_array([$controllerInstance, $action], array_merge($params, [$request]));
            } else {
                return "Method $action not found in controller $controller.";
            }
        }
        return "Controller $controller not found.";
    }

}
