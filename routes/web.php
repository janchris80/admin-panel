<?php

use AppOld\Controllers\Api\UserApiController;
use AppOld\Controllers\AuthController;
use AppOld\Controllers\DashboardController;
use AppOld\Controllers\DbServerController;
use AppOld\Controllers\MigrationPanelController;
use AppOld\Controllers\PermissionController;
use AppOld\Controllers\RoleController;
use AppOld\Controllers\ServerController;
use AppOld\Controllers\SystemController;
use AppOld\Controllers\UserController;
use AppOld\Controllers\UserRoleController;

return function (CoreOld\Router $router) {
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

    // File API Routes
    $router->get('/api/files/listing', \AppOld\Controllers\Api\FileApiController::class, 'getFileListing');
    $router->post('/api/files/integrity-check', \AppOld\Controllers\Api\FileApiController::class, 'runIntegrityCheck');
    $router->get('/api/files/content', \AppOld\Controllers\Api\FileApiController::class, 'getFileContent');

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

    // Database Server Management Routes
    $router->get('/db-servers', DbServerController::class, 'index');
    $router->get('/db-servers/create', DbServerController::class, 'create');
    $router->post('/db-servers', DbServerController::class, 'store');
    $router->get('/db-servers/{id}', DbServerController::class, 'show');
    $router->get('/db-servers/{id}/edit', DbServerController::class, 'edit');
    $router->post('/db-servers/{id}', DbServerController::class, 'update');
    $router->get('/db-servers/{id}/delete', DbServerController::class, 'delete');
    $router->get('/db-servers/{id}/test-connection', DbServerController::class, 'testConnection');
    $router->get('/db-servers/{id}/integrity-check', DbServerController::class, 'checkIntegrity');
    $router->get('/db-servers/{id}/backup', DbServerController::class, 'backup');
    $router->post('/db-servers/{id}/status', DbServerController::class, 'updateStatus');
    $router->get('/db-servers/dashboard', DbServerController::class, 'dashboard');

    // Migration Panel Routes
    $router->get('/migration-panel', MigrationPanelController::class, 'index'); // redirect to /files
    $router->get('/migration-panel/files', MigrationPanelController::class, 'files');
    $router->get('/migration-panel/database', MigrationPanelController::class, 'database');
    $router->get('/migration-panel/settings', MigrationPanelController::class, 'settings');
    $router->get('/migration-panel/logs', MigrationPanelController::class, 'logs');

    // Placeholder routes for other features (will be implemented later)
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