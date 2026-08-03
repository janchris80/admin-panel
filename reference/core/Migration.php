<?php

namespace Core;

class Migration
{
    public static function getAppliedMigrations()
    {
        // Query the migrations table and return the list of applied migrations
        $database = Database::getInstance();
        return $database->query("SELECT * FROM migrations")->fetchAll();
    }

    public static function addMigration($migrationName)
    {
        // Mark the migration as applied by inserting it into the migrations table
        $database = Database::getInstance();
        $database->query("INSERT INTO migrations (migration_name) VALUES (?)", [$migrationName]);
    }

    public static function removeMigration($migrationName)
    {
        // Remove the migration from the migrations table (rollback)
        $database = Database::getInstance();
        $database->query("DELETE FROM migrations WHERE migration_name = ?", [$migrationName]);
    }
}
