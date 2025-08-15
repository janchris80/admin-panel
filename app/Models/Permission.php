<?php

namespace App\Models;

use Core\Model;

class Permission extends Model
{
    protected string $table = 'permissions';
    protected array $fillable = [
        'name',
        'slug',
        'description',
        'module',
        'created_at',
        'updated_at'
    ];

    public static function findBySlug(string $slug)
    {
        $result = static::query()->where('slug', '=', $slug)->first();
        return $result ? new static($result) : null;
    }

    public static function getByModule(string $module): array
    {
        $results = static::query()->where('module', '=', $module)->get();
        $permissions = [];
        
        foreach ($results as $result) {
            $permissions[] = new static($result);
        }
        
        return $permissions;
    }
}
