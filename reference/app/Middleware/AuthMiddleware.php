<?php

namespace App\Middleware;

use Core\Middleware;

class AuthMiddleware extends Middleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        // Since the session is globally started in index.php, no need to session_start()
        if (!$request->isAuthenticated()) {
            redirect('/login');
        }

        return $next($request); // Allow pipeline to continue
    }
}
