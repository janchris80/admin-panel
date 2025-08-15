<?php

// Include autoloader and bootstrap
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../bootstrap.php';

use Core\Database;

echo "Starting RBAC system setup...\n";

try {
    $db = new Database();
    $db->connect();
    echo "✓ Database connected successfully\n";
    
    // Check if tables exist
    $tables = ['permissions', 'roles', 'role_permissions', 'user_roles'];
    foreach ($tables as $table) {
        if (!$db->tableExists($table)) {
            echo "✗ Table '$table' does not exist. Please run migrations first.\n";
            exit(1);
        }
    }
    echo "✓ All required tables exist\n";
    
    // 1. Create Permissions
    echo "\n1. Creating permissions...\n";
    $permissions = [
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
        
        // System Management
        ['name' => 'Access Dashboard', 'slug' => 'dashboard.access', 'description' => 'Can access admin dashboard', 'module' => 'system'],
        ['name' => 'System Settings', 'slug' => 'system.settings', 'description' => 'Can modify system settings', 'module' => 'system'],
        ['name' => 'View Logs', 'slug' => 'system.logs', 'description' => 'Can view system logs', 'module' => 'system'],
    ];
    
    $permissionIds = [];
    foreach ($permissions as $permission) {
        $stmt = $db->getConnection()->prepare("
            INSERT OR IGNORE INTO permissions (name, slug, description, module, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $permission['name'],
            $permission['slug'],
            $permission['description'],
            $permission['module'],
            $now,
            $now
        ]);
        
        if ($stmt->rowCount() > 0) {
            $id = $db->getConnection()->lastInsertId();
            $permissionIds[$permission['slug']] = $id;
            echo "  ✓ Created permission: {$permission['name']}\n";
        } else {
            // Get existing permission ID
            $stmt = $db->getConnection()->prepare("SELECT id FROM permissions WHERE slug = ?");
            $stmt->execute([$permission['slug']]);
            $result = $stmt->fetch();
            $permissionIds[$permission['slug']] = $result['id'];
            echo "  - Permission already exists: {$permission['name']}\n";
        }
    }
    
    // 2. Create Roles
    echo "\n2. Creating roles...\n";
    $roles = [
        ['name' => 'Super Administrator', 'slug' => 'super-admin', 'description' => 'Full system access', 'is_system' => true],
        ['name' => 'Administrator', 'slug' => 'admin', 'description' => 'Administrative access', 'is_system' => true],
        ['name' => 'Moderator', 'slug' => 'moderator', 'description' => 'Moderate content and users', 'is_system' => true],
        ['name' => 'User', 'slug' => 'user', 'description' => 'Standard user access', 'is_system' => true],
    ];
    
    $roleIds = [];
    foreach ($roles as $role) {
        $stmt = $db->getConnection()->prepare("
            INSERT OR IGNORE INTO roles (name, slug, description, is_system, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $role['name'],
            $role['slug'],
            $role['description'],
            $role['is_system'] ? 1 : 0,
            $now,
            $now
        ]);
        
        if ($stmt->rowCount() > 0) {
            $id = $db->getConnection()->lastInsertId();
            $roleIds[$role['slug']] = $id;
            echo "  ✓ Created role: {$role['name']}\n";
        } else {
            // Get existing role ID
            $stmt = $db->getConnection()->prepare("SELECT id FROM roles WHERE slug = ?");
            $stmt->execute([$role['slug']]);
            $result = $stmt->fetch();
            $roleIds[$role['slug']] = $result['id'];
            echo "  - Role already exists: {$role['name']}\n";
        }
    }
    
    // 3. Assign Permissions to Roles
    echo "\n3. Assigning permissions to roles...\n";
    
    // Super Admin gets all permissions
    foreach ($permissionIds as $slug => $permissionId) {
        $stmt = $db->getConnection()->prepare("
            INSERT OR IGNORE INTO role_permissions (role_id, permission_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $roleIds['super-admin'],
            $permissionId,
            $now,
            $now
        ]);
    }
    echo "  ✓ Assigned all permissions to Super Administrator\n";
    
    // Admin gets most permissions (except system.settings and system.logs)
    $adminPermissions = array_filter($permissionIds, function($key) {
        return !in_array($key, ['system.settings', 'system.logs']);
    }, ARRAY_FILTER_USE_KEY);
    
    foreach ($adminPermissions as $slug => $permissionId) {
        $stmt = $db->getConnection()->prepare("
            INSERT OR IGNORE INTO role_permissions (role_id, permission_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $roleIds['admin'],
            $permissionId,
            $now,
            $now
        ]);
    }
    echo "  ✓ Assigned admin permissions to Administrator\n";
    
    // Moderator gets user management and dashboard access
    $moderatorPermissions = ['users.view', 'users.edit', 'dashboard.access'];
    foreach ($moderatorPermissions as $slug) {
        if (isset($permissionIds[$slug])) {
            $stmt = $db->getConnection()->prepare("
                INSERT OR IGNORE INTO role_permissions (role_id, permission_id, created_at, updated_at) 
                VALUES (?, ?, ?, ?)
            ");
            
            $now = date('Y-m-d H:i:s');
            $stmt->execute([
                $roleIds['moderator'],
                $permissionIds[$slug],
                $now,
                $now
            ]);
        }
    }
    echo "  ✓ Assigned moderator permissions to Moderator\n";
    
    // User gets basic permissions
    $userPermissions = ['dashboard.access'];
    foreach ($userPermissions as $slug) {
        if (isset($permissionIds[$slug])) {
            $stmt = $db->getConnection()->prepare("
                INSERT OR IGNORE INTO role_permissions (role_id, permission_id, created_at, updated_at) 
                VALUES (?, ?, ?, ?)
            ");
            
            $now = date('Y-m-d H:i:s');
            $stmt->execute([
                $roleIds['user'],
                $permissionIds[$slug],
                $now,
                $now
            ]);
        }
    }
    echo "  ✓ Assigned basic permissions to User\n";
    
    // 4. Assign Admin Role to Existing Admin User
    echo "\n4. Assigning admin role to existing admin user...\n";
    
    // Find the admin user
    $stmt = $db->getConnection()->prepare("SELECT id FROM users WHERE email = 'admin@example.com' LIMIT 1");
    $stmt->execute();
    $adminUser = $stmt->fetch();
    
    if ($adminUser) {
        // Assign super-admin role
        $stmt = $db->getConnection()->prepare("
            INSERT OR IGNORE INTO user_roles (user_id, role_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        ");
        
        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $adminUser['id'],
            $roleIds['super-admin'],
            $now,
            $now
        ]);
        
        if ($stmt->rowCount() > 0) {
            echo "  ✓ Assigned Super Administrator role to admin@example.com\n";
        } else {
            echo "  - Admin user already has Super Administrator role\n";
        }
    } else {
        echo "  ✗ Admin user not found. Please create admin user first.\n";
    }
    
    echo "\n🎉 RBAC system setup completed successfully!\n";
    echo "✓ Permissions created: " . count($permissions) . "\n";
    echo "✓ Roles created: " . count($roles) . "\n";
    echo "✓ Permission assignments completed\n";
    echo "✓ Admin user role assigned\n";
    
} catch (Exception $e) {
    echo "✗ Error setting up RBAC system: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
} finally {
    if (isset($db)) {
        $db->disconnect();
    }
}
