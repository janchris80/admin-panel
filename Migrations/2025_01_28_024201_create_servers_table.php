<?php

namespace Migrations;

use Core\Database;

class CreateServersTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = '
            CREATE TABLE servers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                url VARCHAR(255) NOT NULL,
                ip VARCHAR(255) NOT NULL,
                status VARCHAR(255) NULL,
                is_sync TINYINT(1) NOT NULL DEFAULT 0,
                is_enabled TINYINT(1) NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL
            )
        ';
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS servers';
        $database->query($sql);
    }
}
