<?php

namespace Migrations;

use Core\Database;

class CreateServersTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = '
             CREATE TABLE IF NOT EXISTS servers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                host VARCHAR(255) NOT NULL,  -- IP or hostname of the server
                username VARCHAR(255) NOT NULL,
                password TEXT,               -- Optional, used for password-based authentication
                private_key TEXT,            -- Optional, for private key-based authentication
                port INT DEFAULT 22,         -- SSH port (default is 22)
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
