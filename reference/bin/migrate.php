<?php
// /bin/migrate.php

require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer autoloader
require_once __DIR__ . '/../bootstrap.php';

use Core\MigrationRunner;

$action = $argv[1] ?? null;

switch ($action) {
    case 'migrate':
        // Run all pending migrations
        MigrationRunner::migrate();
        echo "All pending migrations have been applied.\n";
        break;

    case 'migrate:fresh':
        // Drop all tables and run all migrations from scratch
        MigrationRunner::migrateFresh();
        echo "All tables have been dropped and migrations have been re-applied.\n";
        break;

    case 'rollback':
        // Rollback the last migration
        MigrationRunner::rollback();
        echo "Last migration has been rolled back.\n";
        break;

    default:
        echo "Invalid command. Usage: php migrate.php [migrate|migrate:fresh|rollback]\n";
        break;
}
