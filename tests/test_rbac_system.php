<?php

require_once 'autoload.php';
require_once 'bootstrap.php';

use AppOld\Models\User;
use AppOld\Models\Role;
use AppOld\Models\Permission;
use CoreOld\Database;

echo "🔍 Testing RBAC System...\n\n";

try {
    // Test database connection
    $db = Database::getConnection();
    echo "✅ Database connection successful\n";
    
    // Test if tables exist
    $tables = ['old_users', 'old_roles', 'old_permissions', 'old_user_roles', 'old_role_permissions'];
    foreach ($tables as $table) {
        if (Database::tableExists($table)) {
            echo "✅ Table '$table' exists\n";
        } else {
            echo "❌ Table '$table' missing\n";
        }
    }
    
    echo "\n📊 Current Data:\n";
    
    // Count users
    $userCount = $db->query("SELECT COUNT(*) FROM old_users")->fetchColumn();
    echo "👥 Users: $userCount\n";
    
    // Count roles
    $roleCount = $db->query("SELECT COUNT(*) FROM old_roles")->fetchColumn();
    echo "🏷️ Roles: $roleCount\n";
    
    // Count permissions
    $permissionCount = $db->query("SELECT COUNT(*) FROM old_permissions")->fetchColumn();
    echo "🛡️ Permissions: $permissionCount\n";
    
    // Count user-role assignments
    $userRoleCount = $db->query("SELECT COUNT(*) FROM old_user_roles")->fetchColumn();
    echo "🔗 User-Role assignments: $userRoleCount\n";
    
    // Count role-permission assignments
    $rolePermissionCount = $db->query("SELECT COUNT(*) FROM old_role_permissions")->fetchColumn();
    echo "🔐 Role-Permission assignments: $rolePermissionCount\n";
    
    echo "\n🔍 Testing User-Role-Permission Chain:\n";
    
    // Get first user
    $user = User::find(1);
    if ($user) {
        echo "👤 Testing user: " . $user->getName() . " (ID: {$user->id})\n";
        
        // Get user roles
        $userRoles = $user->getRoles();
        echo "🏷️ User roles (" . count($userRoles) . "): ";
        foreach ($userRoles as $role) {
            echo $role->name . " ";
        }
        echo "\n";
        
        // Get user permissions
        $userPermissions = $user->getPermissions();
        echo "🛡️ User permissions (" . count($userPermissions) . "): ";
        foreach ($userPermissions as $permission) {
            echo $permission->name . " ";
        }
        echo "\n";
        
        // Test permission checking
        if ($user->hasPermission('users.view')) {
            echo "✅ User has 'users.view' permission\n";
        } else {
            echo "❌ User missing 'users.view' permission\n";
        }
        
        if ($user->hasPermission('users.create')) {
            echo "✅ User has 'users.create' permission\n";
        } else {
            echo "❌ User missing 'users.create' permission\n";
        }
        
    } else {
        echo "❌ No users found in database\n";
    }
    
    echo "\n🔍 Testing Role-Permission Relationships:\n";
    
    // Get first role
    $role = Role::find(1);
    if ($role) {
        echo "🏷️ Testing role: " . $role->name . " (ID: {$role->id})\n";
        
        // Get role permissions
        $rolePermissions = $role->getPermissions();
        echo "🛡️ Role permissions (" . count($rolePermissions) . "): ";
        foreach ($rolePermissions as $permission) {
            echo $permission->name . " ";
        }
        echo "\n";
        
        // Get users with this role
        $roleUsers = $role->getUsers();
        echo "👥 Users with this role (" . count($roleUsers) . "): ";
        foreach ($roleUsers as $user) {
            echo $user->getName() . " ";
        }
        echo "\n";
        
    } else {
        echo "❌ No roles found in database\n";
    }
    
    echo "\n✅ RBAC System Test Complete!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📁 File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
