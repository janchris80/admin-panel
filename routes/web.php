<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;

return function (Core\Router $router) {
    // Basic route for testing
    $router->get('/', function() {
        return "Welcome to Admin Panel! <a href='/login'>Login</a>";
    });
    
    // Login routes
    $router->get('/login', AuthController::class, 'showLoginForm');
    $router->post('/login', AuthController::class, 'login');
    
    // Dashboard route (protected)
    $router->get('/dashboard', DashboardController::class, 'index');
    
    // Logout route
    $router->get('/logout', AuthController::class, 'logout');
};
