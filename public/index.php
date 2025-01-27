<?php

require_once '../autoload.php';

use Core\Router;
use App\Providers\AppServiceProvider;


$router = new Router();

// Start session globally
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Bootstrap the application
AppServiceProvider::bootstrap();

// Load web routes safely
$webRoutes = require_once '../routes/web.php';
if (is_callable($webRoutes)) {
    $webRoutes($router);
} else {
    die("Error: Web routes file did not return a valid callable function.");
}

//// Load API routes safely
//$apiRoutes = require_once '../routes/api.php';
//if (is_callable($apiRoutes)) {
//    $apiRoutes($router);
//} else {
//    die("Error: API routes file did not return a valid callable function.");
//}

// Get the requested URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Dispatch and capture the output from the controller
$response = $router->dispatch($requestUri);

// Output the final rendered content
echo $response;
