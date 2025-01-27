<?php

namespace App\Middleware;

class GuestMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        if ($request->isAuthenticated()) {
            redirect('/dashboard');
        }

        return $next($request);
    }
}
