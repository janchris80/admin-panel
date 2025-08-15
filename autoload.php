<?php

// Load Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

// Simple autoloader for our core classes
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = __DIR__ . DIRECTORY_SEPARATOR . $class . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
    // Don't die on missing classes - let it fail gracefully
});
