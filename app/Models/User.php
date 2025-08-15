<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected string $table = 'users';
    protected array $fillable = [
        'first_name',
        'middle_name', 
        'last_name',
        'email',
        'password',
        'role'
    ];
    protected array $hidden = ['password'];

    public function getFullName(): string
    {
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        $name .= ' ' . $this->last_name;
        return $name;
    }

    public static function findByEmail(string $email)
    {
        $result = static::query()->where('email', '=', $email)->first();
        return $result ? new static($result) : null;
    }

    public static function authenticate(string $email, string $password)
    {
        $user = static::findByEmail($email);
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        
        return null;
    }
}
