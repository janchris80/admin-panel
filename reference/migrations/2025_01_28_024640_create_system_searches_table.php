<?php

namespace Migrations;

use Core\Database;

class CreateSystemSearchesTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = "
             CREATE TABLE IF NOT EXISTS system_searches (
                id INT AUTO_INCREMENT PRIMARY KEY,
                query VARCHAR(255) NOT NULL,
                results_count INT DEFAULT 0,
                status ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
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
        $sql = 'DROP TABLE IF EXISTS system_searches';
        $database->query($sql);
    }
}
