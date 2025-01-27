<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\DefaultController;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\DevMiddleware;
use App\Middleware\GuestMiddleware;
use Core\Router;

return function (Router $router) {
    $router->get('/', DefaultController::class);

    $router->group(['middleware' => GuestMiddleware::class], function (Router $router) {
        // GET /login -> Show login form
        $router->get('/login', AuthController::class, 'showLoginForm');

        // POST /login -> Process login
        $router->post('/login', AuthController::class, 'login');

    });

    $router->group(['middleware' => [AuthMiddleware::class, AdminMiddleware::class, DevMiddleware::class]], function (Router $router) {
        $router->get('/dashboard', DashboardController::class, 'index');
        $router->get('/logout', AuthController::class, 'logout');
    });
};
