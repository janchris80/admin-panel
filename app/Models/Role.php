<?php

namespace App\Models;

use Core\Model;

class Role extends Model
{
    protected string $table = 'roles';
    protected array $fillable = [
        'name',
        'slug',
        'description',
        'is_system',
        'created_at',
        'updated_at'
    ];

    public static function findBySlug(string $slug)
    {
        $result = static::query()->where('slug', '=', $slug)->first();
        return $result ? new static($result) : null;
    }

    public static function getSystemRoles(): array
    {
        $results = static::query()->where('is_system', '=', 1)->get();
        $roles = [];
        
        foreach ($results as $result) {
            $roles[] = new static($result);
        }
        
        return $roles;
    }

    public static function getCustomRoles(): array
    {
        $results = static::query()->where('is_system', '=', 0)->get();
        $roles = [];
        
        foreach ($results as $result) {
            $roles[] = new static($result);
        }
        
        return $roles;
    }
}
