<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected static $table = 'users';

    public static function getUserByEmail($email)
    {
        return User::query()
            ->where('email', '=', $email)
            ->first();
    }
}
