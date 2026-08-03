<?php

namespace Core;

use App\Middleware\MiddlewareInterface;
use Closure;
use Exception;

class MiddlewareHandler
{
    /**
     * Handle the array of middleware classes in a pipeline style.
     *
     * @param array $middlewares
     * @param mixed $request
     * @param Closure $destination The final controller/action call
     * @return mixed
     * @throws Exception
     */
    public function handle(array $middlewares, Request $request, Closure $destination): mixed
    {
        // If no middleware left, call the final destination
        if (empty($middlewares)) {
            return $destination($request);
        }

        // Shift off the first middleware
        $middlewareClass = array_shift($middlewares);

        if (!class_exists($middlewareClass)) {
            throw new Exception("Middleware class {$middlewareClass} does not exist.");
        }

        // Instantiate and ensure it implements MiddlewareInterface
        $middlewareInstance = new $middlewareClass();
        if (!$middlewareInstance instanceof MiddlewareInterface) {
            throw new Exception("{$middlewareClass} must implement MiddlewareInterface.");
        }

        // Return the middlewares handle method, passing a closure
        // that calls `handle()` again with the remaining middleware
        return $middlewareInstance->handle($request, function ($request) use ($middlewares, $destination) {
            return $this->handle($middlewares, $request, $destination);
        });
    }
}
