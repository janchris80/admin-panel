<?php

namespace App\Middleware;

interface MiddlewareInterface
{
    /**
     * Handle an incoming request.
     *
     * @param mixed   $request  The request object
     * @param \Closure $next    The next piece of middleware/handler in the pipeline
     * @return mixed
     */
    public function handle($request, \Closure $next);
}
