<?php

// /bootstrap.php

use App\Helpers\CSRF;
use Core\Env;
use Core\Request;
use Core\Session;

// Load the .env file
try {
    Env::load(__DIR__ . '/.env');
} catch (Exception $e) {
    die("Error loading .env: " . $e->getMessage());
}

// Optionally, you can test if the env is loaded correctly
//echo "Env loaded successfully\n";

// Start session if not started
Session::start();

// Generate CSRF token for the session (Middleware-like behavior)
CSRF::generateCsrfToken();

// Automatically append CSRF token to forms using output buffering
ob_start(function ($output) {
    // Inject CSRF token into all forms
    return preg_replace_callback('/<form(.*?)>/i', function ($matches) {
        // Add CSRF token to the form as hidden field
        $csrfTokenField = CSRF::csrfField();
        return '<form' . $matches[1] . '>' . $csrfTokenField;
    }, $output);
});


// Validate CSRF token for every POST request
Request::validateCsrf();