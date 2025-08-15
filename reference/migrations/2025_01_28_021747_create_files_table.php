<?php

namespace Migrations;

use Core\Database;

class CreateFilesTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = '
             CREATE TABLE IF NOT EXISTS files (
                id INT AUTO_INCREMENT PRIMARY KEY,
                file_name VARCHAR(255) NOT NULL,
                file_path TEXT NOT NULL,
                file_size INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL
            );
        ';
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS files';
        $database->query($sql);
    }
}
