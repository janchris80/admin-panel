<?php

namespace Migrations;

use Core\Database;

class CreateBackupsTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = "
             CREATE TABLE IF NOT EXISTS backups (
                id INT AUTO_INCREMENT PRIMARY KEY,
                backup_name VARCHAR(255) NOT NULL,
                backup_data BLOB,
                backup_type ENUM('full', 'incremental') NOT NULL DEFAULT 'full',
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
        $sql = 'DROP TABLE IF EXISTS backups';
        $database->query($sql);
    }
}
