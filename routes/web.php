<?php

use App\Controllers\AuthController;
use App\Controllers\BackupsController;
use App\Controllers\DashboardController;
use App\Controllers\DefaultController;
use App\Controllers\FileComparisonController;
use App\Controllers\MigrationPanelController;
use App\Controllers\NotificationController;
use App\Controllers\PermissionController;
use App\Controllers\ServerController;
use App\Controllers\SystemSearchController;
use App\Controllers\UserController;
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
        $router->post('/login', AuthController::class, 'login');

        $router->get('/register', AuthController::class, 'showRegistrationForm');
        $router->post('/register', AuthController::class, 'register');
    });

    $router->group(['middleware' => [AuthMiddleware::class]], function (Router $router) {
        $router->get('/dashboard', DashboardController::class, 'index');
        $router->get('/server', ServerController::class, 'index');
        $router->get('/file-comparison', FileComparisonController::class, 'index');
        $router->get('/notification', NotificationController::class, 'index');
        $router->get('/system-search', SystemSearchController::class, 'index');
        $router->get('/permission', PermissionController::class, 'index');
        $router->get('/migration-panel', MigrationPanelController::class, 'index');
        $router->get('/backup', BackupsController::class, 'index');
        $router->get('/logout', AuthController::class, 'logout');

        $router->get('/server/{id}/stats', ServerController::class, 'showStats');
        $router->get('/server/{id}/stream-stats', ServerController::class, 'streamStats');

        $router->get('/server/dis', ServerController::class, 'dis');
        $router->get('/server/{server_id}/edit/{ip}/update', ServerController::class, 'test');

        $router->post('/api/user', UserController::class, 'getUsers');

        $router->group(['middleware' => [AdminMiddleware::class]], function (Router $router) {
            //
        });

        $router->group(['middleware' => [DevMiddleware::class]], function (Router $router) {
            //
        });
    });
};
