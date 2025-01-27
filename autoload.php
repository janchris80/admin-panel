<?php

require_once __DIR__ . '/vendor/autoload.php';


// Load helper functions globally
require_once __DIR__ . '/app/Helpers/helpers.php';

spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);  // Convert namespace to directory separator
    $file = __DIR__ . DIRECTORY_SEPARATOR . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    } else {
        die("The class {$class} could not be loaded from {$file}");
    }
});
