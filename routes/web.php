<?php

use App\Controllers\Api\UserApiController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PermissionController;
use App\Controllers\RoleController;
use App\Controllers\ServerController;
use App\Controllers\SystemController;
use App\Controllers\UserController;
use App\Controllers\UserRoleController;

return function (Core\Router $router) {
    // Debug logging to local file

    // Basic route for testing
    $router->get('/', DashboardController::class, 'index');

    // Auth routes
    $router->get('/login', AuthController::class, 'showLoginForm');
    $router->post('/login', AuthController::class, 'login');
    $router->get('/register', AuthController::class, 'showRegisterForm');
    $router->post('/register', AuthController::class, 'register');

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

    // API Routes for AJAX requests
    $router->get('/api/users', UserApiController::class, 'index');
    $router->get('/api/users/{id}', UserApiController::class, 'show');
    $router->post('/api/users', UserApiController::class, 'store');
    $router->post('/api/users/{id}', UserApiController::class, 'update');
    $router->get('/api/users/{id}/delete', UserApiController::class, 'destroy');
    $router->get('/api/users/{id}/roles', UserApiController::class, 'getRoles');
    $router->get('/api/roles', UserApiController::class, 'getAvailableRoles');
    $router->post('/api/users/bulk-assign-roles', UserApiController::class, 'bulkAssignRoles');

    // Server Management Routes
    $router->get('/servers', ServerController::class, 'index');
    $router->get('/servers/create', ServerController::class, 'create');
    $router->post('/servers', ServerController::class, 'store');
    $router->get('/servers/{id}', ServerController::class, 'show');
    $router->get('/servers/{id}/edit', ServerController::class, 'edit');
    $router->post('/servers/{id}', ServerController::class, 'update');
    $router->get('/servers/{id}/delete', ServerController::class, 'delete');
    $router->get('/servers/{id}/ping', ServerController::class, 'ping');
    $router->post('/servers/{id}/status', ServerController::class, 'updateStatus');

    // System Management Routes
    $router->get('/systems', SystemController::class, 'index');
    $router->get('/systems/create', SystemController::class, 'create');
    $router->post('/systems', SystemController::class, 'store');
    $router->get('/systems/{id}', SystemController::class, 'show');
    $router->get('/systems/{id}/edit', SystemController::class, 'edit');
    $router->post('/systems/{id}', SystemController::class, 'update');
    $router->get('/systems/{id}/delete', SystemController::class, 'delete');
    $router->get('/systems/{id}/integrity-check', SystemController::class, 'checkIntegrity');
    $router->get('/systems/{id}/health-check', SystemController::class, 'healthCheck');
    $router->post('/systems/{id}/status', SystemController::class, 'updateStatus');

    // Placeholder routes for other features (will be implemented later)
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
};