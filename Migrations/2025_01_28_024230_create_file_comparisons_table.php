<?php

namespace Migrations;

use Core\Database;

class CreateFileComparisonsTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = '
             CREATE TABLE IF NOT EXISTS file_comparisons (
                id INT AUTO_INCREMENT PRIMARY KEY,
                file_id INT NOT NULL,
                comparison_result TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL,
                FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE
            )
        ';
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS file_comparisons';
        $database->query($sql);
    }
}
