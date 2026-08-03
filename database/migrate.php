<?php

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../bootstrap.php';

use CoreOld\Database;

echo "Starting database migration...\n";

try {
    // Ensure database connection
    Database::connect();
    echo "✓ Database connected successfully\n";
    
    // Get all migration files
    $migrationFiles = glob(__DIR__ . '/migrations/*.php');
    sort($migrationFiles);
    
    if (empty($migrationFiles)) {
        echo "No migration files found.\n";
        exit;
    }
    
    echo "Found " . count($migrationFiles) . " migration(s)\n\n";
    
    foreach ($migrationFiles as $file) {
        $filename = basename($file, '.php');
        echo "Running migration: $filename... ";
        
        require_once $file;
        
        // Extract class name from filename
        $className = str_replace(['001_', '002_', '003_', '004_', '005_', '006_', '007_', '008_', '009_'], '', $filename);
        $className = str_replace('_', '', ucwords($className, '_'));
        
        if (class_exists($className)) {
            $migration = new $className();
            $migration->up();
            echo "✓ DONE\n";
        } else {
            echo "✗ FAILED - Class not found\n";
        }
    }
    
    echo "\n✓ All migrations completed successfully!\n";
    
} catch (Exception $e) {
    echo "✗ Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
