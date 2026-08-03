<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../bootstrap.php';

use CoreOld\Router;

try {
    $router = new Router();

    // Load routes
    $routes = require_once __DIR__ . '/../routes/web.php';
    if (is_callable($routes)) {
        $routes($router);
    }
    
    // Get current URI
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Dispatch the route
    $response = $router->dispatch($uri);
    
    // Output response
    if ($response) {
        echo $response;
    }
    
} catch (Exception $e) {
    // Simple error handling
    if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
        echo "Error: " . $e->getMessage();
        echo "<br>File: " . $e->getFile() . ":" . $e->getLine();
    } else {
        echo "Something went wrong. Please try again.";
    }
}
