<?php

namespace AppOld\Helpers;

use AppOld\Models\User;
use CoreOld\Session;

class PermissionHelper
{
    /**
     * Check if current user has a specific permission
     */
    public static function hasPermission(string $permission): bool
    {
        if (!Session::has('user')) {
            return false;
        }

        $userId = Session::get('user')['id'];
        $user = User::find($userId);

        if (!$user) {
            return false;
        }

        return $user->hasPermission($permission);
    }

    /**
     * Check if current user has any of the specified permissions
     */
    public static function hasAnyPermission(array $permissions): bool
    {
        if (!Session::has('user')) {
            return false;
        }

        $userId = Session::get('user')['id'];
        $user = User::find($userId);

        if (!$user) {
            return false;
        }

        return $user->hasAnyPermission($permissions);
    }

    /**
     * Check if current user has all of the specified permissions
     */
    public static function hasAllPermissions(array $permissions): bool
    {
        if (!Session::has('user')) {
            return false;
        }

        $userId = Session::get('user')['id'];
        $user = User::find($userId);

        if (!$user) {
            return false;
        }

        foreach ($permissions as $permission) {
            if (!$user->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get current user object
     */
    public static function getCurrentUser(): ?User
    {
        if (!Session::has('user')) {
            return null;
        }

        $userId = Session::get('user')['id'];
        return User::find($userId);
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated(): bool
    {
        return Session::has('user');
    }

    /**
     * Require permission or redirect with error
     */
    public static function requirePermission(string $permission): void
    {
        if (!self::hasPermission($permission)) {
            Session::set('notification', [
                'message' => 'Access denied. You do not have permission to view this page.',
                'type' => 'error'
            ]);

            // Redirect back to previous page or dashboard
            $referer = $_SERVER['HTTP_REFERER'] ?? '/dashboard';
            header("Location: $referer");
            exit;
        }
    }

    /**
     * Require any of the specified permissions or redirect with error
     */
    public static function requireAnyPermission(array $permissions): void
    {
        if (!self::hasAnyPermission($permissions)) {
            Session::set('notification', [
                'message' => 'Access denied. You do not have permission to view this page.',
                'type' => 'error'
            ]);

            // Redirect back to previous page or dashboard
            $referer = $_SERVER['HTTP_REFERER'] ?? '/dashboard';
            header("Location: $referer");
            exit;
        }
    }
}
