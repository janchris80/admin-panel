<?php

namespace AppOld\Helpers;

use CoreOld\Session;
use AppOld\Models\User;

class RBAC
{
    public static function user(): ?User
    {
        $userData = Session::get('user');
        if (!$userData) {
            return null;
        }
        
        return User::find($userData['id']);
    }

    public static function check(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        
        return $user->hasPermission($permission);
    }

    public static function hasRole(string $role): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        
        return $user->hasRole($role);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('admin') || self::hasRole('super-admin');
    }

    public static function isSuperAdmin(): bool
    {
        return self::hasRole('super-admin');
    }

    public static function isModerator(): bool
    {
        return self::hasRole('moderator') || self::isAdmin();
    }

    public static function requirePermission(string $permission): void
    {
        if (!self::check($permission)) {
            http_response_code(403);
            echo "Access Denied: You don't have permission to access this resource.";
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        if (!self::hasRole($role)) {
            http_response_code(403);
            echo "Access Denied: You don't have the required role to access this resource.";
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        if (!self::isAdmin()) {
            http_response_code(403);
            echo "Access Denied: Administrator access required.";
            exit;
        }
    }

    public static function requireSuperAdmin(): void
    {
        if (!self::isSuperAdmin()) {
            http_response_code(403);
            echo "Access Denied: Super Administrator access required.";
            exit;
        }
    }
}
