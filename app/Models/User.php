<?php

namespace AppOld\Models;

use CoreOld\Model;

class User extends Model
{
    protected string $table = 'old_users';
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
        return static::query()->where('email', '=', $email)->first();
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

    // RBAC Methods
    public function hasRole(string $roleSlug): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_user_roles ur 
            JOIN old_roles r ON ur.role_id = r.id 
            WHERE ur.user_id = ? AND r.slug = ?
        ");
        $stmt->execute([$this->id, $roleSlug]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function hasPermission(string $permissionSlug): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_user_roles ur 
            JOIN old_role_permissions rp ON ur.role_id = rp.role_id 
            JOIN old_permissions p ON rp.permission_id = p.id 
            WHERE ur.user_id = ? AND p.slug = ?
        ");
        $stmt->execute([$this->id, $permissionSlug]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function getRoles(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT r.* 
            FROM old_roles r 
            JOIN old_user_roles ur ON r.id = ur.role_id 
            WHERE ur.user_id = ?
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $roles = [];
        foreach ($results as $result) {
            $roles[] = new Role($result);
        }
        return $roles;
    }

    public function getPermissions(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT DISTINCT p.* 
            FROM old_permissions p 
            JOIN old_role_permissions rp ON p.id = rp.permission_id 
            JOIN old_user_roles ur ON rp.role_id = ur.role_id 
            WHERE ur.user_id = ?
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $permissions = [];
        foreach ($results as $result) {
            $permissions[] = new Permission($result);
        }
        return $permissions;
    }

    public function hasRoleById(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_user_roles 
            WHERE user_id = ? AND role_id = ?
        ");
        $stmt->execute([$this->id, $roleId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function assignRole(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            INSERT IGNORE INTO user_roles (user_id, role_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        return $stmt->execute([$this->id, $roleId, $now, $now]);
    }

    public function removeRole(int $roleId): bool
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            DELETE FROM old_user_roles 
            WHERE user_id = ? AND role_id = ?
        ");
        return $stmt->execute([$this->id, $roleId]);
    }

    public function syncRoles(array $roleIds): bool
    {
        $db = \CoreOld\Database::getConnection();
        
        try {
            // Start transaction
            $db->beginTransaction();
            
            // Remove all existing roles
            $stmt = $db->prepare("DELETE FROM old_user_roles WHERE user_id = ?");
            $stmt->execute([$this->id]);
            
            // Add new roles
            if (!empty($roleIds)) {
                $stmt = $db->prepare("
                    INSERT INTO old_user_roles (user_id, role_id, created_at, updated_at) 
                    VALUES (?, ?, ?, ?)
                ");
                
                $now = date('Y-m-d H:i:s');
                foreach ($roleIds as $roleId) {
                    $stmt->execute([$this->id, $roleId, $now, $now]);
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

    /**
     * Get all permissions for this user (including inherited from roles)
     */
    public function getAllPermissions(): array
    {
        $db = \CoreOld\Database::getConnection();
        $stmt = $db->prepare("
            SELECT DISTINCT p.* 
            FROM old_permissions p 
            JOIN old_role_permissions rp ON p.id = rp.permission_id 
            JOIN old_user_roles ur ON rp.role_id = ur.role_id 
            WHERE ur.user_id = ?
            ORDER BY p.module, p.name
        ");
        $stmt->execute([$this->id]);
        $results = $stmt->fetchAll();
        
        $permissions = [];
        foreach ($results as $result) {
            $permissions[] = new Permission($result);
        }
        return $permissions;
    }

    /**
     * Check if user has any of the given permissions
     */
    public function hasAnyPermission(array $permissionSlugs): bool
    {
        if (empty($permissionSlugs)) {
            return false;
        }
        
        $db = \CoreOld\Database::getConnection();
        $placeholders = str_repeat('?,', count($permissionSlugs) - 1) . '?';
        $stmt = $db->prepare("
            SELECT COUNT(*) as count 
            FROM old_user_roles ur 
            JOIN old_role_permissions rp ON ur.role_id = rp.role_id 
            JOIN old_permissions p ON rp.permission_id = p.id 
            WHERE ur.user_id = ? AND p.slug IN ($placeholders)
        ");
        
        $params = array_merge([$this->id], $permissionSlugs);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'] > 0;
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
