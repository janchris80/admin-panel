<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;

return function (Core\Router $router) {
    // Debug logging to local file
    $logFile = __DIR__ . '/../debug.log';
    $timestamp = date('Y-m-d H:i:s');
    
    //file_put_contents($logFile, "[$timestamp] Routes: Loading web routes...\n", FILE_APPEND | LOCK_EX);
    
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
    
    // Debug logging
    //file_put_contents($logFile, "[$timestamp] Routes: User routes registered: /users, /users/create, /users/{id}/edit, /users/{id}/delete\n", FILE_APPEND | LOCK_EX);
    
    // Placeholder routes for other features (will be implemented later)
    $router->get('/servers', function() { return "Server Management - Coming Soon!"; });
    $router->get('/file-comparison', function() { return "File Comparison - Coming Soon!"; });
    $router->get('/notifications', function() { return "Notifications - Coming Soon!"; });
    $router->get('/system-search', function() { return "System Search - Coming Soon!"; });
    $router->get('/permissions', function() { return "Permissions - Coming Soon!"; });
    $router->get('/migration-panel', function() { return "Migration Panel - Coming Soon!"; });
    $router->get('/backups', function() { return "Backups - Coming Soon!"; });
    
    //file_put_contents($logFile, "[$timestamp] Routes: All routes loaded successfully\n", FILE_APPEND | LOCK_EX);
};
