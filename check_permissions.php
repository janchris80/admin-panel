<?php

require_once 'autoload.php';
require_once 'bootstrap.php';

use AppOld\Models\Permission;
use CoreOld\Database;

echo "🔍 Checking Permissions...\n\n";

try {
    $db = Database::getConnection();
    echo "✅ Database connection successful\n";
    
    // Check if permissions table exists
    if (!Database::tableExists('old_permissions')) {
        echo "❌ Permissions table does not exist!\n";
        exit;
    }
    
    // Count existing permissions
    $permissionCount = $db->query("SELECT COUNT(*) FROM old_permissions")->fetchColumn();
    echo "📊 Current permissions: $permissionCount\n";
    
    if ($permissionCount == 0) {
        echo "\n⚠️ No permissions found! Creating default permissions...\n";
        
        // Create default permissions
        $defaultPermissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'description' => 'Can view user list and details', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'description' => 'Can create new users', 'module' => 'users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'description' => 'Can edit existing users', 'module' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'description' => 'Can delete users', 'module' => 'users'],
            
            // Role Management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'description' => 'Can view role list and details', 'module' => 'roles'],
            ['name' => 'Create Roles', 'slug' => 'roles.create', 'description' => 'Can create new roles', 'module' => 'roles'],
            ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'description' => 'Can edit existing roles', 'module' => 'roles'],
            ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'description' => 'Can delete roles', 'module' => 'roles'],
            
            // Permission Management
            ['name' => 'View Permissions', 'slug' => 'permissions.view', 'description' => 'Can view permission list and details', 'module' => 'permissions'],
            ['name' => 'Create Permissions', 'slug' => 'permissions.create', 'description' => 'Can create new permissions', 'module' => 'permissions'],
            ['name' => 'Edit Permissions', 'slug' => 'permissions.edit', 'description' => 'Can edit existing permissions', 'module' => 'permissions'],
            ['name' => 'Delete Permissions', 'slug' => 'permissions.delete', 'description' => 'Can delete permissions', 'module' => 'permissions'],
            
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'description' => 'Can view admin dashboard', 'module' => 'dashboard'],
            
            // System
            ['name' => 'System Admin', 'slug' => 'system.admin', 'description' => 'Full system access', 'module' => 'system'],
        ];
        
        $created = 0;
        foreach ($defaultPermissions as $permissionData) {
            try {
                $permission = Permission::create([
                    'name' => $permissionData['name'],
                    'slug' => $permissionData['slug'],
                    'description' => $permissionData['description'],
                    'module' => $permissionData['module'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                
                if ($permission) {
                    echo "✅ Created: {$permissionData['name']}\n";
                    $created++;
                }
            } catch (Exception $e) {
                echo "❌ Failed to create {$permissionData['name']}: " . $e->getMessage() . "\n";
            }
        }
        
        echo "\n📈 Created $created permissions\n";
        
    } else {
        echo "\n🔍 Existing permissions:\n";
        $permissions = $db->query("SELECT * FROM old_permissions ORDER BY module, name")->fetchAll();
        
        $modules = [];
        foreach ($permissions as $permission) {
            $modules[$permission['module']][] = $permission['name'];
        }
        
        foreach ($modules as $module => $permissionNames) {
            echo "\n📁 Module: $module\n";
            foreach ($permissionNames as $name) {
                echo "  - $name\n";
            }
        }
    }
    
    // Test Permission model methods
    echo "\n🧪 Testing Permission Model:\n";
    
    $permissions = Permission::all();
    echo "✅ Permission::all() returned " . count($permissions) . " permissions\n";
    
    $modules = Permission::getModules();
    echo "✅ Permission::getModules() returned: " . implode(', ', $modules) . "\n";
    
    echo "\n✅ Permissions check complete!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📁 File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
