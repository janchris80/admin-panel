<?php

namespace App\Middleware;

use App\Helpers\Helper;

class GuestMiddleware implements MiddlewareInterface
{
    public function handle($request, \Closure $next)
    {
        if ($request->isAuthenticated()) {
            redirect(Helper::$defaultHome);
        }

        return $next($request);
    }
}
