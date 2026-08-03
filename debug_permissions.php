<?php

require_once 'autoload.php';
require_once 'bootstrap.php';

use AppOld\Models\Permission;
use AppOld\Models\Role;
use CoreOld\Database;

echo "🔍 Debugging Permissions Issue...\n\n";

try {
    // Test database connection
    $db = Database::getConnection();
    echo "✅ Database connection successful\n";
    
    // Check permissions table
    echo "\n📊 Permissions Table:\n";
    if (Database::tableExists('old_permissions')) {
        echo "✅ Permissions table exists\n";
        
        $permissionCount = $db->query("SELECT COUNT(*) FROM old_permissions")->fetchColumn();
        echo "📈 Total permissions: $permissionCount\n";
        
        if ($permissionCount > 0) {
            echo "\n🔍 Sample permissions:\n";
            $permissions = $db->query("SELECT * FROM old_permissions LIMIT 5")->fetchAll();
            foreach ($permissions as $permission) {
                echo "- ID: {$permission['id']}, Name: {$permission['name']}, Module: {$permission['module']}\n";
            }
        } else {
            echo "❌ No permissions found in database!\n";
        }
    } else {
        echo "❌ Permissions table does not exist!\n";
    }
    
    // Check roles table
    echo "\n📊 Roles Table:\n";
    if (Database::tableExists('old_roles')) {
        echo "✅ Roles table exists\n";
        
        $roleCount = $db->query("SELECT COUNT(*) FROM old_roles")->fetchColumn();
        echo "📈 Total roles: $roleCount\n";
        
        if ($roleCount > 0) {
            echo "\n🔍 Sample roles:\n";
            $roles = $db->query("SELECT * FROM old_roles LIMIT 5")->fetchAll();
            foreach ($roles as $role) {
                echo "- ID: {$role['id']}, Name: {$role['name']}, Slug: {$role['slug']}\n";
            }
        } else {
            echo "❌ No roles found in database!\n";
        }
    } else {
        echo "❌ Roles table does not exist!\n";
    }
    
    // Test Permission model methods
    echo "\n🧪 Testing Permission Model:\n";
    
    try {
        $permissions = Permission::all();
        echo "✅ Permission::all() returned " . count($permissions) . " permissions\n";
        
        $modules = Permission::getModules();
        echo "✅ Permission::getModules() returned: " . implode(', ', $modules) . "\n";
        
    } catch (Exception $e) {
        echo "❌ Permission model error: " . $e->getMessage() . "\n";
    }
    
    // Test Role model methods
    echo "\n🧪 Testing Role Model:\n";
    
    try {
        $roles = Role::all();
        echo "✅ Role::all() returned " . count($roles) . " roles\n";
        
        if (count($roles) > 0) {
            $firstRole = $roles[0];
            echo "✅ First role: {$firstRole->name} (ID: {$firstRole->id})\n";
            
            $rolePermissions = $firstRole->getPermissions();
            echo "✅ Role permissions: " . count($rolePermissions) . " permissions\n";
            
            foreach ($rolePermissions as $permission) {
                echo "  - {$permission->name} ({$permission->module})\n";
            }
        }
        
    } catch (Exception $e) {
        echo "❌ Role model error: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ Debug complete!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📁 File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
