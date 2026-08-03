<?php

namespace Core;

use Core\Database;
use Exception;

class MigrationRunner
{
    public static function migrate()
    {
        // Ensure the migrations table exists
        self::createMigrationsTableIfNeeded();

        // Get the list of applied migrations
        $appliedMigrations = Migration::getAppliedMigrations();

        // Get the list of all migration files
        $migrationFiles = self::getMigrationFiles();

        // Get only the migrations that haven't been applied yet
        $pendingMigrations = array_diff($migrationFiles, array_column($appliedMigrations, 'migration_name'));

        // Run all pending migrations
        foreach ($pendingMigrations as $migration) {
            self::runMigration($migration);
        }
    }

    public static function migrateFresh()
    {
        // Drop all tables and recreate them
        self::dropAllTables();

        // Ensure the migrations table exists after dropping tables
        self::createMigrationsTableIfNeeded();

        // Run all migrations from scratch
        self::migrate();
    }

    private static function createMigrationsTableIfNeeded()
    {
        // Check if the migrations table exists
        $database = Database::getInstance();
        $result = $database->query("SHOW TABLES LIKE 'migrations'")->fetch();

        // If the migrations table doesn't exist, create it
        if (!$result) {
            // Manually include the migration file for CreateMigrationsTable
            require_once __DIR__ . '/../migrations/2025_01_28_000000_create_migrations_table.php';

            // Now run the 'up' method of the CreateMigrationsTable migration
            $migration = new \Migrations\CreateMigrationsTable();
            $migration->up();

            echo "Migrations table created.\n";
        }
    }

    private static function getMigrationFiles()
    {
        // Assuming your migration files are stored in the 'migrations' directory
        $migrationDir = __DIR__ . '/../migrations/';
        $files = scandir($migrationDir);
        return array_filter($files, fn($file) => strpos($file, '.php') !== false);
    }

    // In your MigrationRunner.php, adjust the `runMigration` method
    private static function runMigration($migrationFile)
    {
        // Extract the class name from the migration filename (strip timestamp and convert to PascalCase)
        $migrationClassName = pathinfo($migrationFile, PATHINFO_FILENAME);

        // Remove the timestamp part from the filename (we know it's the first 15 characters)
        $migrationClassName = substr($migrationClassName, 17); // Remove the datetime part (e.g., '2025_01_28_024201')

        // Convert the filename to PascalCase (e.g., 'create_servers_table' to 'CreateServersTable')
        $migrationClassName = str_replace('_', '', ucwords($migrationClassName, '_'));

        // Adjust namespace
        $migrationClassName = '\\Migrations\\' . $migrationClassName;

//        // Load the migration file
        require_once __DIR__ . '/../migrations/' . $migrationFile;

        // Check if the class exists and run the migration
        if (class_exists($migrationClassName)) {
            $migration = new $migrationClassName();
            $migration->up(); // Run the migration
            dump($migration);
            Migration::addMigration($migrationFile); // Mark this migration as applied
        } else {
            throw new Exception("Migration class '{$migrationClassName}' not found.");
        }
    }



    public static function rollback()
    {
        // Get applied migrations
        $appliedMigrations = Migration::getAppliedMigrations();

        // Rollback the most recent migration
        if (!empty($appliedMigrations)) {
            $migrationName = $appliedMigrations[count($appliedMigrations) - 1]['migration_name'];

            // Include and execute the 'down' method for the migration
            require_once __DIR__ . '/../migrations/' . $migrationName;

            $migrationClass = pathinfo($migrationName, PATHINFO_FILENAME);
            $migrationClass = '\\Migrations\\' . $migrationClass; // Adjust namespace if needed

            if (class_exists($migrationClass)) {
                $migration = new $migrationClass();
                $migration->down();
                Migration::removeMigration($migrationName); // Remove from the migrations table
            } else {
                throw new Exception("Migration class '{$migrationClass}' not found.");
            }
        }
    }

    private static function dropAllTables()
    {
        // Drop all tables, including the 'migrations' table
        $database = Database::getInstance();
        $tables = $database->query("SHOW TABLES")->fetchAll();

        foreach ($tables as $table) {
            $tableName = $table[0]; // Assuming the table name is in the first column
            $database->query("DROP TABLE IF EXISTS $tableName");
            echo "Dropped table: $tableName\n";
        }
    }
}
