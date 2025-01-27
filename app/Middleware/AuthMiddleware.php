<?php

namespace App\Middleware;

class AuthMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        // Since the session is globally started in index.php, no need to session_start()
        if (!$request->user()) {
            redirect('/login');
        }

        return $next($request); // Allow pipeline to continue
    }
}
