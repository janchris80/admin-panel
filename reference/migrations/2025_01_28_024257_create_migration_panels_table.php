<?php

namespace Migrations;

use Core\Database;

class CreateMigrationPanelsTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = "
             CREATE TABLE IF NOT EXISTS migration_panels (
                id INT AUTO_INCREMENT PRIMARY KEY,
                panel_name VARCHAR(255) NOT NULL,
                status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL
            )
        ";
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS migration_panels';
        $database->query($sql);
    }
}
