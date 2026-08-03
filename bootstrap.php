<?php

// Simple bootstrap - just load environment and start session
use CoreOld\Env;
use CoreOld\Session;

// Load environment variables
try {
    Env::load(__DIR__ . '/.env');
} catch (Exception $e) {
    // Don't die, just log the error
    error_log("Warning: Could not load .env file: " . $e->getMessage());
}

// Start session
Session::start();

// Set error reporting based on environment
if (Env::get('APP_DEBUG', 'false') === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Initialize error handler
CoreOld\ErrorHandler::init();
