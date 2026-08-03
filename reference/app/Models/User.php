<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected static $table = 'users';
    protected static $timestamps = true;
    protected static $softDelete = true;
    protected static $hidden = ['password', 'remember_token']; // Hide the password field

    public function getUserByEmail($email)
    {
        // Use static::where(...) to get the BuilderProxy
        return static::where('email', '=', $email)->first();
    }

    // Set the remember token for a user
    public function setRememberToken($userId, $token)
    {
        $user = static::find($userId);
        if ($user) {
            $user->remember_token = $token;
            $user->save(); // calls performUpdate()
            return $user;
        }
        return null;
    }


    public static function getUserByRememberToken($token)
    {
        return self::where('remember_token', '=', $token)->first();
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }
}
