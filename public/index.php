<?php

require_once '../autoload.php';
require_once __DIR__ . '/../bootstrap.php'; // Include the bootstrap file to load .env

use Core\Router;
use Core\ExceptionHandler;

$router = new Router();

// Start session globally
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Register the global exception handler
set_exception_handler(function ($e) {
    $handler = new ExceptionHandler();
    $handler->handle($e);
});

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
