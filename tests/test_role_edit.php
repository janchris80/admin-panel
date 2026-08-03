<?php

require_once '../autoload.php';
require_once '../bootstrap.php';

use AppOld\Models\Role;
use AppOld\Models\Permission;
use CoreOld\Database;

echo "🔍 Testing Role Edit & Permission Assignment...\n\n";

try {
    // Test database connection
    $db = Database::getConnection();
    echo "✅ Database connection successful\n";
    
    // Test if tables exist
    $tables = ['old_roles', 'old_permissions', 'old_role_permissions'];
    foreach ($tables as $table) {
        if (Database::tableExists($table)) {
            echo "✅ Table '$table' exists\n";
        } else {
            echo "❌ Table '$table' missing\n";
        }
    }
    
    echo "\n📊 Current Data:\n";
    
    // Count roles
    $roleCount = $db->query("SELECT COUNT(*) FROM old_roles")->fetchColumn();
    echo "🏷️ Roles: $roleCount\n";
    
    // Count permissions
    $permissionCount = $db->query("SELECT COUNT(*) FROM old_permissions")->fetchColumn();
    echo "🛡️ Permissions: $permissionCount\n";
    
    // Count role-permission assignments
    $rolePermissionCount = $db->query("SELECT COUNT(*) FROM old_role_permissions")->fetchColumn();
    echo "🔐 Role-Permission assignments: $rolePermissionCount\n";
    
    echo "\n🔍 Testing Role-Permission Assignment:\n";
    
    // Get first role
    $role = Role::find(1);
    if ($role) {
        echo "🏷️ Testing role: " . $role->name . " (ID: {$role->id})\n";
        
        // Get current permissions
        $currentPermissions = $role->getPermissions();
        echo "🛡️ Current permissions (" . count($currentPermissions) . "): ";
        foreach ($currentPermissions as $permission) {
            echo $permission->name . " ";
        }
        echo "\n";
        
        // Test permission assignment
        echo "\n🧪 Testing permission assignment...\n";
        
        // Get first permission
        $permission = Permission::find(1);
        if ($permission) {
            echo "🛡️ Testing with permission: " . $permission->name . " (ID: {$permission->id})\n";
            
            // Check if already assigned
            if ($role->hasPermission($permission->id)) {
                echo "ℹ️ Permission already assigned, removing first...\n";
                $role->removePermission($permission->id);
                echo "✅ Permission removed\n";
            }
            
            // Assign permission
            if ($role->assignPermission($permission->id)) {
                echo "✅ Permission assigned successfully\n";
            } else {
                echo "❌ Failed to assign permission\n";
            }
            
            // Verify assignment
            if ($role->hasPermission($permission->id)) {
                echo "✅ Permission assignment verified\n";
            } else {
                echo "❌ Permission assignment verification failed\n";
            }
            
        } else {
            echo "❌ No permissions found in database\n";
        }
        
        // Test permission syncing
        echo "\n🧪 Testing permission syncing...\n";
        
        // Get all permission IDs
        $allPermissions = Permission::all();
        $permissionIds = array_column($allPermissions, 'id');
        
        // Take first 3 permissions for testing
        $testPermissionIds = array_slice($permissionIds, 0, 3);
        echo "🛡️ Syncing with permissions: " . implode(', ', $testPermissionIds) . "\n";
        
        if ($role->syncPermissions($testPermissionIds)) {
            echo "✅ Permissions synced successfully\n";
            
            // Verify sync
            $syncedPermissions = $role->getPermissions();
            $syncedIds = array_column($syncedPermissions, 'id');
            
            echo "🛡️ Synced permissions (" . count($syncedPermissions) . "): ";
            foreach ($syncedPermissions as $permission) {
                echo $permission->name . " ";
            }
            echo "\n";
            
            if (count(array_intersect($testPermissionIds, $syncedIds)) === count($testPermissionIds)) {
                echo "✅ Permission sync verification successful\n";
            } else {
                echo "❌ Permission sync verification failed\n";
            }
            
        } else {
            echo "❌ Permission sync failed\n";
        }
        
    } else {
        echo "❌ No roles found in database\n";
    }
    
    echo "\n✅ Role Edit & Permission Test Complete!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📁 File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
