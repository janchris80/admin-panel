<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../bootstrap.php';

echo "Starting database seeding...\n";

function runSeeder($path)
{
    if (file_exists($path)) {
        echo "Running seeder: $path...\n";
        require_once $path;
        echo "✓ Seeder finished: $path\n\n";
        return true;
    }
    echo "✗ Seeder not found: $path\n";
    return false;
}

try {
    // Execute in specific order
    //runSeeder(__DIR__ . '/seeder/user_seed.php');
    runSeeder(__DIR__ . '/seeder/rbac.php');

    echo "✓ All seeders executed successfully!\n";
} catch (Exception $e) {
    echo "✗ Seeding failed: " . $e->getMessage() . "\n";
    exit(1);
}