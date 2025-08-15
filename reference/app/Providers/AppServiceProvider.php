<?php

namespace App\Providers;

use Core\Database;
use Core\Model;

class AppServiceProvider
{
    public static function bootstrap()
    {
        // Initialize the Database
        $database = new Database();

        // Set it globally for all models through the base model
        Model::setDatabase($database);
    }
}
