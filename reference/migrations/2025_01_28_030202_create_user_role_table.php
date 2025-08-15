<?php

namespace Migrations;

use Core\Database;

class CreateUserRoleTable
{
    public function up()
    {
        $database = Database::getInstance();
        $sql = '
             CREATE TABLE IF NOT EXISTS user_role (
                user_id INT NOT NULL,
                role_id INT NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
                PRIMARY KEY (user_id, role_id)
            )
        ';
        $database->query($sql);
    }

    public function down()
    {
        $database = Database::getInstance();
        $sql = 'DROP TABLE IF EXISTS user_role';
        $database->query($sql);
    }
}
