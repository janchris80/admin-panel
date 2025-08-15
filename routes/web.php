<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\PermissionController;
use App\Controllers\RoleController;
use App\Controllers\UserRoleController;

return function (Core\Router $router) {
    // Debug logging to local file
    $logFile = __DIR__ . '/../logs/' . date('Y-m-d_') . 'debug.log';
    $timestamp = date('Y-m-d H:i:s');

    file_put_contents($logFile, "[$timestamp] Routes: Loading web routes...\n", FILE_APPEND | LOCK_EX);

    // Basic route for testing
    $router->get('/', function () {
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

    // Permission Management Routes
    $router->get('/permissions', PermissionController::class, 'index');
    $router->get('/permissions/create', PermissionController::class, 'create');
    $router->post('/permissions', PermissionController::class, 'store');
    $router->get('/permissions/{id}/edit', PermissionController::class, 'edit');
    $router->post('/permissions/{id}', PermissionController::class, 'update');
    $router->get('/permissions/{id}/delete', PermissionController::class, 'delete');

               // Role Management Routes
           $router->get('/roles', RoleController::class, 'index');
           $router->get('/roles/create', RoleController::class, 'create');
           $router->post('/roles', RoleController::class, 'store');
           $router->get('/roles/{id}', RoleController::class, 'show');
           $router->get('/roles/{id}/edit', RoleController::class, 'edit');
           $router->post('/roles/{id}', RoleController::class, 'update');
           $router->get('/roles/{id}/delete', RoleController::class, 'delete');

           // User-Role Management Routes
           $router->get('/user-role', UserRoleController::class, 'index');
           $router->get('/user-role/{id}', UserRoleController::class, 'show');
           $router->post('/user-role/assign', UserRoleController::class, 'assignRole');
           $router->post('/user-role/remove', UserRoleController::class, 'removeRole');
           $router->post('/user-role/bulk-assign', UserRoleController::class, 'bulkAssign');
           $router->post('/user-role/{id}/sync', UserRoleController::class, 'syncRoles');

    // Debug logging
    file_put_contents($logFile, "[$timestamp] Routes: User, Permission, and Role routes registered\n", FILE_APPEND | LOCK_EX);

    // Placeholder routes for other features (will be implemented later)
    $router->get('/servers', function () {
        return "Server Management - Coming Soon!";
    });
    $router->get('/file-comparison', function () {
        return "File Comparison - Coming Soon!";
    });
    $router->get('/notifications', function () {
        return "Notifications - Coming Soon!";
    });
    $router->get('/system-search', function () {
        return "System Search - Coming Soon!";
    });
    $router->get('/migration-panel', function () {
        return "Migration Panel - Coming Soon!";
    });
    $router->get('/backups', function () {
        return "Backups - Coming Soon!";
    });

    file_put_contents($logFile, "[$timestamp] Routes: All routes loaded successfully\n", FILE_APPEND | LOCK_EX);
};
