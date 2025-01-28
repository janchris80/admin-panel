<?php

require_once '../autoload.php';
require_once __DIR__ . '/../bootstrap.php'; // Include the bootstrap file to load .env

use Core\Router;
use Core\ExceptionHandler;

// Register the global exception handler early
set_exception_handler(function ($e) {
    $handler = new ExceptionHandler();
    $handler->handle($e);
});

// Continue with normal routing logic (this will not execute because of the exception above)
$router = new Router();

// Load web routes safely
$webRoutes = require_once '../routes/web.php';
if (is_callable($webRoutes)) {
    $webRoutes($router);
} else {
    die("Error: Web routes file did not return a valid callable function.");
}

// Get the requested URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Dispatch and capture the output from the controller
$response = $router->dispatch($requestUri);

// Output the final rendered content
echo $response;
