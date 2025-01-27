<?php

require_once '../autoload.php';

use Core\Router;
use Core\ExceptionHandler;
use Core\Env;

// Load the .env file
try {
    Env::load(__DIR__ . '/../.env');
} catch (Exception $e) {
    throw new Exception($e->getMessage());
}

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
