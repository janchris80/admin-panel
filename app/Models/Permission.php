<?php

namespace AppOld\Models;

use CoreOld\Model;

class Permission extends Model
{
    protected string $table = 'old_permissions';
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

    public static function findByModule(string $module): array
    {
        $results = static::query()->where('module', '=', $module)->get();
        $permissions = [];
        
        foreach ($results as $result) {
            $permissions[] = new static($result);
        }
        
        return $permissions;
    }

    public static function getModules(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("SELECT DISTINCT module FROM old_permissions ORDER BY module");
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        return array_column($results, 'module');
    }

    public function getRoles(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT r.* 
            FROM old_roles r 
            JOIN old_role_permissions rp ON r.id = rp.role_id 
            WHERE rp.permission_id = ?
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $roles = [];
        foreach ($results as $result) {
            $roles[] = new Role($result);
        }
        return $roles;
    }

    public function getRoleCount(): int
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_role_permissions 
            WHERE permission_id = ?
        ");
        $stmt->execute([$this->id]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function isAssignedToRole(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_role_permissions 
            WHERE permission_id = ? AND role_id = ?
        ");
        $stmt->execute([$this->id, $roleId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function assignToRole(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            INSERT IGNORE INTO old_role_permissions (role_id, permission_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        return $stmt->execute([$roleId, $this->id, $now, $now]);
    }

    public function removeFromRole(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            DELETE FROM old_role_permissions 
            WHERE permission_id = ? AND role_id = ?
        ");
        return $stmt->execute([$this->id, $roleId]);
    }
}
