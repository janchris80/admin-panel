<?php
// /migrations/2025_01_28_create_migrations_table.php

namespace Migrations;

use Core\Database;

class CreateMigrationsTable
{
    public function up()
    {
        $database = Database::getInstance();

        // Only create the migrations table if it doesn't exist
        $sql = '
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration_name VARCHAR(255) NOT NULL,
                applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ';
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS migrations';
        $database->query($sql);
    }
}
