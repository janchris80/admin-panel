<?php

namespace App\Middleware;

class DevMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        if (!$request->user() || !in_array($request->user()['role'], ['admin', 'dev'])) {
            abort(403, 'Forbidden');
        }

        return $next($request); // Allow pipeline to continue
    }
}
