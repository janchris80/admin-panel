<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected static $table = 'users';

    public static function getUserByEmail($email)
    {
        return self::where('email', '=', $email)
            ->first();
    }

    // Set the remember token for a user
    public function setRememberToken($userId, $token)
    {
        return $this->update($userId, ['remember_token' => $token]);
    }

    public static function getUserByRememberToken($token)
    {
        return self::where('remember_token', '=', $token)->first();
    }
}
