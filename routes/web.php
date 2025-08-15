<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;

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
    
    // User Management Routes
    $router->get('/users', UserController::class, 'index');
    $router->get('/users/create', UserController::class, 'create');
    $router->post('/users', UserController::class, 'store');
    $router->get('/users/{id}/edit', UserController::class, 'edit');
    $router->post('/users/{id}', UserController::class, 'update');
    $router->get('/users/{id}/delete', UserController::class, 'delete');
    
    // Placeholder routes for other features (will be implemented later)
    $router->get('/servers', function() { return "Server Management - Coming Soon!"; });
    $router->get('/file-comparison', function() { return "File Comparison - Coming Soon!"; });
    $router->get('/notifications', function() { return "Notifications - Coming Soon!"; });
    $router->get('/system-search', function() { return "System Search - Coming Soon!"; });
    $router->get('/permissions', function() { return "Permissions - Coming Soon!"; });
    $router->get('/migration-panel', function() { return "Migration Panel - Coming Soon!"; });
    $router->get('/backups', function() { return "Backups - Coming Soon!"; });
};
