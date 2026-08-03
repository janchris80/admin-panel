<?php

namespace AppOld\Models;

use CoreOld\Model;

class Role extends Model
{
    protected string $table = 'old_roles';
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

    public function getPermissions(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT p.* 
            FROM old_permissions p 
            JOIN old_role_permissions rp ON p.id = rp.permission_id 
            WHERE rp.role_id = ?
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $permissions = [];
        foreach ($results as $result) {
            $permissions[] = new Permission($result);
        }
        return $permissions;
    }

    public function getUsers(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT u.* 
            FROM old_users u 
            JOIN old_user_roles ur ON u.id = ur.user_id 
            WHERE ur.role_id = ?
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $users = [];
        foreach ($results as $result) {
            $users[] = new User($result);
        }
        return $users;
    }

    public function getPermissionCount(): int
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_role_permissions 
            WHERE role_id = ?
        ");
        $stmt->execute([$this->id]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function getUserCount(): int
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_user_roles 
            WHERE role_id = ?
        ");
        $stmt->execute([$this->id]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function hasPermission(int $permissionId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_role_permissions 
            WHERE role_id = ? AND permission_id = ?
        ");
        $stmt->execute([$this->id, $permissionId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function assignPermission(int $permissionId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            INSERT IGNORE INTO old_role_permissions (role_id, permission_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        return $stmt->execute([$this->id, $permissionId, $now, $now]);
    }

    public function removePermission(int $permissionId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            DELETE FROM old_role_permissions 
            WHERE role_id = ? AND permission_id = ?
        ");
        return $stmt->execute([$this->id, $permissionId]);
    }

    public function syncPermissions(array $permissionIds): bool
    {
        $db = \CoreOld\Database::getConnection();
        
        try {
            // Start transaction
            $db->beginTransaction();
            
            // Remove all existing permissions
            $stmt = $db->prepare("DELETE FROM old_role_permissions WHERE role_id = ?");
            $stmt->execute([$this->id]);
            
            // Add new permissions
            if (!empty($permissionIds)) {
                $stmt = $db->prepare("
                    INSERT INTO old_role_permissions (role_id, permission_id, created_at, updated_at) 
                    VALUES (?, ?, ?, ?)
                ");
                
                $now = date('Y-m-d H:i:s');
                foreach ($permissionIds as $permissionId) {
                    $stmt->execute([$this->id, $permissionId, $now, $now]);
                }
            }
            
            // Commit transaction
            $db->commit();
            return true;
            
        } catch (\Exception $e) {
            // Rollback on error
            $db->rollBack();
            throw $e;
        }
    }

    public function isSystemRole(): bool
    {
        return (bool)$this->is_system;
    }

    public function canBeDeleted(): bool
    {
        // System roles cannot be deleted
        if ($this->isSystemRole()) {
            return false;
        }
        
        // Roles with assigned users cannot be deleted
        if ($this->getUserCount() > 0) {
            return false;
        }
        
        return true;
    }
}
