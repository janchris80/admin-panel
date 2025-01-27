<?php

namespace App\Middleware;

class GuestMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        if (isset($_SESSION['user'])) {
            redirect('/dashboard');
        }

        return $next($request);
    }
}
