<?php

// Include autoloader and bootstrap
require_once __DIR__ . '/../../autoload.php';
require_once __DIR__ . '/../../bootstrap.php';

use CoreOld\Database;

echo "Starting RBAC system setup...\n";

try {
    $db = new Database();
    $db->connect();
    echo "Database connected successfully\n";

    // Check if tables exist
    $tables = ['old_permissions', 'old_roles', 'old_role_permissions', 'old_user_roles'];
    foreach ($tables as $table) {
        if (!$db->tableExists($table)) {
            echo "Table '$table' does not exist. Please run migrations first.\n";
            exit(1);
        }
    }
    echo "All required tables exist\n";

    // Load data from files
    $dataPath = __DIR__ . '/data/';

    if (!file_exists($dataPath . 'permissions.php')) {
        echo "Error: permissions.php not found in data directory\n";
        exit(1);
    }

    if (!file_exists($dataPath . 'roles.php')) {
        echo "Error: roles.php not found in data directory\n";
        exit(1);
    }

    if (!file_exists($dataPath . 'role_permissions.php')) {
        echo "Error: role_permissions.php not found in data directory\n";
        exit(1);
    }

    $permissionsData = require $dataPath . 'permissions.php';
    $rolesData = require $dataPath . 'roles.php';
    $rolePermissionsData = require $dataPath . 'role_permissions.php';

    echo "Data files loaded successfully\n";

    // Clear existing RBAC data for fresh setup
    echo "\nClearing existing RBAC data for fresh setup...\n";
    $db->getConnection()->exec("TRUNCATE TABLE old_user_roles");
    $db->getConnection()->exec("TRUNCATE TABLE old_role_permissions");
    $db->getConnection()->exec("TRUNCATE TABLE old_roles");
    $db->getConnection()->exec("TRUNCATE TABLE old_permissions");
    echo "Existing RBAC data cleared\n";

    // 1. Create Permissions
    echo "\n1. Creating permissions...\n";
    $permissionIds = [];

    // Process permissions in order (core, migration, servers, etc.)
    foreach ($permissionsData as $module => $permissions) {
        echo "  Processing {$module} permissions...\n";

        foreach ($permissions as $permission) {
            $stmt = $db->getConnection()->prepare(
                "
                INSERT INTO old_permissions (name, slug, description, module, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?)
            "
            );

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
            echo "    Created permission: {$permission['name']}\n";
        }
    }

    // 2. Create Roles
    echo "\n2. Creating roles...\n";
    $roleIds = [];

    foreach ($rolesData as $role) {
        $stmt = $db->getConnection()->prepare(
            "
            INSERT INTO old_roles (name, slug, description, is_system, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?)
        "
        );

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
        echo "  Created role: {$role['name']}\n";
    }

    // 3. Assign Permissions to Roles
    echo "\n3. Assigning permissions to roles...\n";

    foreach ($rolePermissionsData as $roleSlug => $permissions) {
        if (!isset($roleIds[$roleSlug])) {
            echo "  Warning: Role '{$roleSlug}' not found, skipping...\n";
            continue;
        }

        $roleId = $roleIds[$roleSlug];
        $assignedCount = 0;

        foreach ($permissions as $permissionSlug) {
            if (isset($permissionIds[$permissionSlug])) {
                $stmt = $db->getConnection()->prepare(
                    "
                    INSERT INTO old_role_permissions (role_id, permission_id, created_at, updated_at) 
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
                $assignedCount++;
            } else {
                echo "    Warning: Permission '{$permissionSlug}' not found for role '{$roleSlug}'\n";
            }
        }

        echo "  Assigned {$assignedCount} permissions to " . ucfirst(str_replace('-', ' ', $roleSlug)) . "\n";
    }

    // 4. Assign Super Admin Role to Existing Admin User
    echo "\n4. Assigning super admin role to existing admin user...\n";

    // Find the admin user
    $stmt = $db->getConnection()->prepare("SELECT id FROM old_users WHERE email = 'admin@example.com' LIMIT 1");
    $stmt->execute();
    $adminUser = $stmt->fetch();

    if ($adminUser && isset($roleIds['super-admin'])) {
        // Assign super-admin role
        $stmt = $db->getConnection()->prepare(
            "
            INSERT INTO old_user_roles (user_id, role_id, created_at, updated_at) 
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

        echo "  Assigned Super Administrator role to admin@example.com\n";
    } else {
        if (!$adminUser) {
            echo "  Admin user (admin@example.com) not found. Please create admin user first.\n";
        }
        if (!isset($roleIds['super-admin'])) {
            echo "  Super Administrator role not found in roles data.\n";
        }
    }

    // 5. Summary
    echo "\nRBAC system setup completed successfully!\n";

    // Count totals
    $totalPermissions = 0;
    foreach ($permissionsData as $permissions) {
        $totalPermissions += count($permissions);
    }

    echo "Total permissions created: {$totalPermissions}\n";
    echo "Total roles created: " . count($rolesData) . "\n";

    // Count role_permissions for verification
    $stmt = $db->getConnection()->query("SELECT COUNT(*) as count FROM old_role_permissions");
    $count = $stmt->fetch()['count'];
    echo "Total permission assignments: {$count}\n";

    if ($adminUser && isset($roleIds['super-admin'])) {
        echo "Admin user role assigned\n";
    }

    // Show role permission counts
    echo "\nRole Permission Summary:\n";
    foreach ($rolePermissionsData as $roleSlug => $permissions) {
        $roleName = ucfirst(str_replace('-', ' ', $roleSlug));
        echo "  - {$roleName}: " . count($permissions) . " permissions\n";
    }
} catch (Exception $e) {
    echo "Error setting up RBAC system: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
} finally {
    if (isset($db)) {
        $db->disconnect();
    }
}