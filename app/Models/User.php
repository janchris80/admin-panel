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
        'role',
        'created_at',
        'updated_at'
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

    public function getName(): string
    {
        return $this->getFullName();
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

    // Helper method to check if email exists
    public static function emailExists(string $email, ?int $excludeId = null): bool
    {
        $query = static::query()->where('email', '=', $email);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        return $query->first() !== null;
    }

    // Magic method to access properties
    public function __get(string $name)
    {
        if (property_exists($this, $name)) {
            return $this->$name;
        }
        
        if (isset($this->attributes[$name])) {
            return $this->attributes[$name];
        }
        
        return null;
    }

    // Magic method to set properties
    public function __set(string $name, $value): void
    {
        if (property_exists($this, $name)) {
            $this->$name = $value;
        } else {
            $this->attributes[$name] = $value;
        }
    }
}
