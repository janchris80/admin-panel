<?php

// /bootstrap.php

use Core\Env;

// Load the .env file
try {
    Env::load(__DIR__ . '/.env');
} catch (Exception $e) {
    die("Error loading .env: " . $e->getMessage());
}

// Optionally, you can test if the env is loaded correctly
//echo "Env loaded successfully\n";
