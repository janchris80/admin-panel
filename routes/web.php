<?php

use App\Controllers\AuthController;

return function (Core\Router $router) {
    // Basic route for testing
    $router->get('/', function() {
        return "Welcome to Admin Panel! <a href='/login'>Login</a>";
    });
    
    // Login route
    $router->get('/login', AuthController::class, 'showLoginForm');
};
