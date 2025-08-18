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

    // Clear existing data for fresh seeding (optional - remove if you want to keep existing data)
    echo "\nClearing existing RBAC data for fresh setup...\n";
    $db->getConnection()->exec("DELETE FROM user_roles");
    $db->getConnection()->exec("DELETE FROM role_permissions");
    $db->getConnection()->exec("DELETE FROM roles");
    $db->getConnection()->exec("DELETE FROM permissions");
    echo "✓ Existing RBAC data cleared\n";

    // 1. Create Permissions
    echo "\n1. Creating permissions...\n";
    $permissions = [
        // User Management
        [
            'name' => 'View Users',
            'slug' => 'users.view',
            'description' => 'Can view user list and details',
            'module' => 'users'
        ],
        [
            'name' => 'Create Users',
            'slug' => 'users.create',
            'description' => 'Can create new users',
            'module' => 'users'
        ],
        [
            'name' => 'Edit Users',
            'slug' => 'users.edit',
            'description' => 'Can edit existing users',
            'module' => 'users'
        ],
        ['name' => 'Delete Users', 'slug' => 'users.delete', 'description' => 'Can delete users', 'module' => 'users'],

        // Role Management
        ['name' => 'View Roles', 'slug' => 'roles.view', 'description' => 'Can view role list and details', 'module' => 'roles'],
        ['name' => 'Create Roles', 'slug' => 'roles.create', 'description' => 'Can create new roles', 'module' => 'roles'],
        ['name' => 'Edit Roles', 'slug' => 'roles.edit', 'description' => 'Can edit existing roles', 'module' => 'roles'],
        ['name' => 'Delete Roles', 'slug' => 'roles.delete', 'description' => 'Can delete roles', 'module' => 'roles'],

        // Permission Management
        [
            'name' => 'View Permissions',
            'slug' => 'permissions.view',
            'description' => 'Can view permission list and details',
            'module' => 'permissions'
        ],
        [
            'name' => 'Create Permissions',
            'slug' => 'permissions.create',
            'description' => 'Can create new permissions',
            'module' => 'permissions'
        ],
        [
            'name' => 'Edit Permissions',
            'slug' => 'permissions.edit',
            'description' => 'Can edit existing permissions',
            'module' => 'permissions'
        ],
        [
            'name' => 'Delete Permissions',
            'slug' => 'permissions.delete',
            'description' => 'Can delete permissions',
            'module' => 'permissions'
        ],

        // System Management
        [
            'name' => 'Access Dashboard',
            'slug' => 'dashboard.access',
            'description' => 'Can access admin dashboard',
            'module' => 'system'
        ],
        [
            'name' => 'System Settings',
            'slug' => 'system.settings',
            'description' => 'Can modify system settings',
            'module' => 'system'
        ],
        ['name' => 'View Logs', 'slug' => 'system.logs', 'description' => 'Can view system logs', 'module' => 'system'],
        [
            'name' => 'System Backup',
            'slug' => 'system.backup',
            'description' => 'Can create and manage system backups',
            'module' => 'system'
        ],
    ];

    $permissionIds = [];
    foreach ($permissions as $permission) {
        $stmt = $db->getConnection()->prepare("
            INSERT INTO permissions (name, slug, description, module, created_at, updated_at) 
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

        $id = $db->getConnection()->lastInsertId();
        $permissionIds[$permission['slug']] = $id;
        echo "  ✓ Created permission: {$permission['name']}\n";
    }

    // 2. Create Roles
    echo "\n2. Creating roles...\n";
    $roles = [
        [
            'name' => 'Super Administrator',
            'slug' => 'super-admin',
            'description' => 'Full system access with all permissions',
            'is_system' => true
        ],
        [
            'name' => 'Administrator',
            'slug' => 'admin',
            'description' => 'Administrative access excluding system-critical functions',
            'is_system' => true
        ],
        [
            'name' => 'Moderator',
            'slug' => 'moderator',
            'description' => 'Moderate content and manage users',
            'is_system' => true
        ],
        [
            'name' => 'User',
            'slug' => 'user',
            'description' => 'Standard user access with dashboard only',
            'is_system' => true
        ],
    ];

    $roleIds = [];
    foreach ($roles as $role) {
        $stmt = $db->getConnection()->prepare("
            INSERT INTO roles (name, slug, description, is_system, created_at, updated_at) 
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

        $id = $db->getConnection()->lastInsertId();
        $roleIds[$role['slug']] = $id;
        echo "  ✓ Created role: {$role['name']}\n";
    }

    // 3. Assign Permissions to Roles
    echo "\n3. Assigning permissions to roles...\n";

    // Define role permissions explicitly
    $rolePermissions = [
        'super-admin' => array_keys($permissionIds), // All permissions
        'admin' => [
            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            // Role Management
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            // Permission Management
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',
            // System (limited)
            'dashboard.access',
            'system.logs'
        ],
        'moderator' => [
            // User Management (limited)
            'users.view',
            'users.edit',
            // Basic access
            'dashboard.access'
        ],
        'user' => [
            'dashboard.access'
        ]
    ];

    // Assign permissions to roles
    foreach ($rolePermissions as $roleSlug => $permissions) {
        $roleId = $roleIds[$roleSlug];

        foreach ($permissions as $permissionSlug) {
            if (isset($permissionIds[$permissionSlug])) {
                $stmt = $db->getConnection()->prepare(
                    "
                    INSERT INTO role_permissions (role_id, permission_id, created_at, updated_at) 
                    VALUES (?, ?, ?, ?)
                "
                );

                $now = date('Y-m-d H:i:s');
                $stmt->execute([
                    $roleId,
                    $permissionIds[$permissionSlug],
                    $now,
                    $now
                ]);
            }
        }

        echo "  ✓ Assigned " . count($permissions) . " permissions to " . ucfirst(
                str_replace('-', ' ', $roleSlug)
            ) . "\n";
    }

    // 4. Assign Admin Role to Existing Admin User
    echo "\n4. Assigning admin role to existing admin user...\n";

    // Find the admin user
    $stmt = $db->getConnection()->prepare("SELECT id FROM users WHERE email = 'admin@example.com' LIMIT 1");
    $stmt->execute();
    $adminUser = $stmt->fetch();

    if ($adminUser) {
        // Assign super-admin role
        $stmt = $db->getConnection()->prepare("
            INSERT INTO user_roles (user_id, role_id, created_at, updated_at) 
            VALUES (?, ?, ?, ?)
        "
        );

        $now = date('Y-m-d H:i:s');
        $stmt->execute([
            $adminUser['id'],
            $roleIds['super-admin'],
            $now,
            $now
        ]);

        echo "  ✓ Assigned Super Administrator role to admin@example.com\n";
    } else {
        echo "  ⚠ Admin user (admin@example.com) not found. Please create admin user first.\n";
    }

    // 5. Summary
    echo "\n🎉 RBAC system setup completed successfully!\n";
    echo "✓ Permissions created: " . count($permissions) . "\n";
    echo "✓ Roles created: " . count($roles) . "\n";

    // Count role_permissions for verification
    $stmt = $db->getConnection()->query("SELECT COUNT(*) as count FROM role_permissions");
    $count = $stmt->fetch()['count'];
    echo "✓ Total permission assignments: " . $count . "\n";

    echo "✓ Admin user role assigned\n";
    echo "\nRole Permission Summary:\n";
    echo "  - Super Administrator: " . count($rolePermissions['super-admin']) . " permissions\n";
    echo "  - Administrator: " . count($rolePermissions['admin']) . " permissions\n";
    echo "  - Moderator: " . count($rolePermissions['moderator']) . " permissions\n";
    echo "  - User: " . count($rolePermissions['user']) . " permissions\n";
} catch (Exception $e) {
    echo "✗ Error setting up RBAC system: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
} finally {
    if (isset($db)) {
        $db->disconnect();
    }
}