<?php

namespace App\Middleware;

class AdminMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        if (!$request->user() || $request->user()['role'] !== 'admin') {
            abort(403, 'Forbidden');
        }

        return $next($request); // Allow pipeline to continue
    }
}
