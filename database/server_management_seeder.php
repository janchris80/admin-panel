<?php

// Include autoloader and bootstrap
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../bootstrap.php';

use Core\Database;

echo "Starting Server Management RBAC setup...\n";

try {
    $db = new Database();
    $db->connect();
    echo "✓ Database connected successfully\n";

    // Check if tables exist
    $tables = ['permissions', 'roles', 'role_permissions'];
    foreach ($tables as $table) {
        if (!$db->tableExists($table)) {
            echo "✗ Table '$table' does not exist. Please run migrations first.\n";
            exit(1);
        }
    }
    echo "✓ All required tables exist\n";

    // 1. Create Server Management Permissions
    echo "\n1. Creating server management permissions...\n";
    $serverPermissions = [
        // Server Management
        [
            'name' => 'View Servers',
            'slug' => 'servers.view',
            'description' => 'Can view server list and details',
            'module' => 'servers'
        ],
        [
            'name' => 'Create Servers',
            'slug' => 'servers.create',
            'description' => 'Can add new servers to the system',
            'module' => 'servers'
        ],
        [
            'name' => 'Edit Servers',
            'slug' => 'servers.edit',
            'description' => 'Can edit server configurations',
            'module' => 'servers'
        ],
        [
            'name' => 'Delete Servers',
            'slug' => 'servers.delete',
            'description' => 'Can remove servers from the system',
            'module' => 'servers'
        ],
        [
            'name' => 'Start Servers',
            'slug' => 'servers.start',
            'description' => 'Can start server instances',
            'module' => 'servers'
        ],
        [
            'name' => 'Stop Servers',
            'slug' => 'servers.stop',
            'description' => 'Can stop server instances',
            'module' => 'servers'
        ],
        [
            'name' => 'Restart Servers',
            'slug' => 'servers.restart',
            'description' => 'Can restart server instances',
            'module' => 'servers'
        ],
        [
            'name' => 'Server Console Access',
            'slug' => 'servers.console',
            'description' => 'Can access server console/terminal',
            'module' => 'servers'
        ],

        // Server Monitoring
        [
            'name' => 'View Server Stats',
            'slug' => 'servers.stats',
            'description' => 'Can view server performance statistics',
            'module' => 'servers'
        ],
        [
            'name' => 'View Server Logs',
            'slug' => 'servers.logs',
            'description' => 'Can view server logs and error reports',
            'module' => 'servers'
        ],
        [
            'name' => 'Server Resource Monitor',
            'slug' => 'servers.monitor',
            'description' => 'Can monitor server resources (CPU, RAM, Disk)',
            'module' => 'servers'
        ],

        // File Management
        [
            'name' => 'View Server Files',
            'slug' => 'servers.files.view',
            'description' => 'Can browse server files and directories',
            'module' => 'servers'
        ],
        [
            'name' => 'Edit Server Files',
            'slug' => 'servers.files.edit',
            'description' => 'Can edit server configuration files',
            'module' => 'servers'
        ],
        [
            'name' => 'Upload Files',
            'slug' => 'servers.files.upload',
            'description' => 'Can upload files to server',
            'module' => 'servers'
        ],
        [
            'name' => 'Download Files',
            'slug' => 'servers.files.download',
            'description' => 'Can download files from server',
            'module' => 'servers'
        ],
        [
            'name' => 'Delete Server Files',
            'slug' => 'servers.files.delete',
            'description' => 'Can delete server files and directories',
            'module' => 'servers'
        ],

        // Backup Management
        [
            'name' => 'Create Backups',
            'slug' => 'servers.backup.create',
            'description' => 'Can create server backups',
            'module' => 'servers'
        ],
        [
            'name' => 'View Backups',
            'slug' => 'servers.backup.view',
            'description' => 'Can view backup list and details',
            'module' => 'servers'
        ],
        [
            'name' => 'Restore Backups',
            'slug' => 'servers.backup.restore',
            'description' => 'Can restore server from backups',
            'module' => 'servers'
        ],
        [
            'name' => 'Delete Backups',
            'slug' => 'servers.backup.delete',
            'description' => 'Can delete server backups',
            'module' => 'servers'
        ],

        // Network Management
        [
            'name' => 'Manage Server Ports',
            'slug' => 'servers.ports',
            'description' => 'Can configure server ports and networking',
            'module' => 'servers'
        ],
        [
            'name' => 'Manage Firewall',
            'slug' => 'servers.firewall',
            'description' => 'Can configure server firewall rules',
            'module' => 'servers'
        ],

        // Database Management (if applicable)
        [
            'name' => 'Server Database Access',
            'slug' => 'servers.database',
            'description' => 'Can access and manage server databases',
            'module' => 'servers'
        ],

        // Advanced Server Management
        [
            'name' => 'Server SSH Access',
            'slug' => 'servers.ssh',
            'description' => 'Can access servers via SSH',
            'module' => 'servers'
        ],
        [
            'name' => 'Install Server Software',
            'slug' => 'servers.software',
            'description' => 'Can install and manage server software',
            'module' => 'servers'
        ],
        [
            'name' => 'Server System Updates',
            'slug' => 'servers.updates',
            'description' => 'Can perform system updates on servers',
            'module' => 'servers'
        ],
    ];

    $serverPermissionIds = [];
    foreach ($serverPermissions as $permission) {
        // Check if permission already exists
        $stmt = $db->getConnection()->prepare("SELECT id FROM permissions WHERE slug = ?");
        $stmt->execute([$permission['slug']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $serverPermissionIds[$permission['slug']] = $existing['id'];
            echo "  - Permission already exists: {$permission['name']}\n";
            continue;
        }

        $stmt = $db->getConnection()->prepare(
            "
            INSERT INTO permissions (name, slug, description, module, created_at, updated_at) 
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
        $serverPermissionIds[$permission['slug']] = $id;
        echo "  ✓ Created permission: {$permission['name']}\n";
    }

    // 2. Create Server Management Roles
    echo "\n2. Creating server management roles...\n";
    $serverRoles = [
        [
            'name' => 'Server Administrator',
            'slug' => 'server-admin',
            'description' => 'Full server management access',
            'is_system' => false
        ],
        [
            'name' => 'Server Operator',
            'slug' => 'server-operator',
            'description' => 'Basic server operations (start/stop/restart)',
            'is_system' => false
        ],
        [
            'name' => 'Server Monitor',
            'slug' => 'server-monitor',
            'description' => 'Read-only access to server stats and logs',
            'is_system' => false
        ],
        [
            'name' => 'Backup Manager',
            'slug' => 'backup-manager',
            'description' => 'Manage server backups only',
            'is_system' => false
        ],
    ];

    $serverRoleIds = [];
    foreach ($serverRoles as $role) {
        // Check if role already exists
        $stmt = $db->getConnection()->prepare("SELECT id FROM roles WHERE slug = ?");
        $stmt->execute([$role['slug']]);
        $existing = $stmt->fetch();

        if ($existing) {
            $serverRoleIds[$role['slug']] = $existing['id'];
            echo "  - Role already exists: {$role['name']}\n";
            continue;
        }

        $stmt = $db->getConnection()->prepare(
            "
            INSERT INTO roles (name, slug, description, is_system, created_at, updated_at) 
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
        $serverRoleIds[$role['slug']] = $id;
        echo "  ✓ Created role: {$role['name']}\n";
    }

    // 3. Assign Server Permissions to Roles
    echo "\n3. Assigning server permissions to roles...\n";

    $serverRolePermissions = [
        'server-admin' => array_keys($serverPermissionIds), // All server permissions
        'server-operator' => [
            'servers.view',
            'servers.start',
            'servers.stop',
            'servers.restart',
            'servers.stats',
            'servers.logs',
            'servers.monitor',
            'servers.files.view',
            'servers.files.download'
        ],
        'server-monitor' => [
            'servers.view',
            'servers.stats',
            'servers.logs',
            'servers.monitor',
            'servers.files.view',
            'servers.backup.view'
        ],
        'backup-manager' => [
            'servers.view',
            'servers.backup.create',
            'servers.backup.view',
            'servers.backup.restore',
            'servers.backup.delete'
        ]
    ];

    // Clear existing assignments for these roles to prevent duplicates
    foreach ($serverRoleIds as $roleId) {
        $stmt = $db->getConnection()->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt->execute([$roleId]);
    }

    // Assign permissions to roles
    foreach ($serverRolePermissions as $roleSlug => $permissions) {
        if (!isset($serverRoleIds[$roleSlug])) {
            continue;
        }

        $roleId = $serverRoleIds[$roleSlug];
        $assignedCount = 0;

        foreach ($permissions as $permissionSlug) {
            if (isset($serverPermissionIds[$permissionSlug])) {
                $stmt = $db->getConnection()->prepare(
                    "
                    INSERT INTO role_permissions (role_id, permission_id, created_at, updated_at) 
                    VALUES (?, ?, ?, ?)
                "
                );

                $now = date('Y-m-d H:i:s');
                $stmt->execute([
                    $roleId,
                    $serverPermissionIds[$permissionSlug],
                    $now,
                    $now
                ]);
                $assignedCount++;
            }
        }

        echo "  ✓ Assigned {$assignedCount} permissions to " . ucfirst(str_replace('-', ' ', $roleSlug)) . "\n";
    }

    // 4. Also assign server permissions to existing super-admin role
    echo "\n4. Adding server permissions to Super Administrator role...\n";
    $stmt = $db->getConnection()->prepare("SELECT id FROM roles WHERE slug = 'super-admin' LIMIT 1");
    $stmt->execute();
    $superAdminRole = $stmt->fetch();

    if ($superAdminRole) {
        foreach ($serverPermissionIds as $permissionSlug => $permissionId) {
            $stmt = $db->getConnection()->prepare(
                "
                INSERT IGNORE INTO role_permissions (role_id, permission_id, created_at, updated_at) 
                VALUES (?, ?, ?, ?)
            "
            );

            $now = date('Y-m-d H:i:s');
            $stmt->execute([
                $superAdminRole['id'],
                $permissionId,
                $now,
                $now
            ]);
        }
        echo "  ✓ Added " . count($serverPermissionIds) . " server permissions to Super Administrator\n";
    }

    // 5. Summary
    echo "\n🎉 Server Management RBAC setup completed successfully!\n";
    echo "✓ Server permissions created: " . count($serverPermissions) . "\n";
    echo "✓ Server roles created: " . count($serverRoles) . "\n";

    echo "\nServer Role Permission Summary:\n";
    echo "  - Server Administrator: " . count($serverRolePermissions['server-admin']) . " permissions (Full Access)\n";
    echo "  - Server Operator: " . count($serverRolePermissions['server-operator']) . " permissions (Operations)\n";
    echo "  - Server Monitor: " . count($serverRolePermissions['server-monitor']) . " permissions (Read-only)\n";
    echo "  - Backup Manager: " . count($serverRolePermissions['backup-manager']) . " permissions (Backup only)\n";

    echo "\n📋 Next Steps:\n";
    echo "  1. Assign these roles to users as needed\n";
    echo "  2. Implement permission checks in your server management controllers\n";
    echo "  3. Create middleware to enforce these permissions\n";
} catch (Exception $e) {
    echo "✗ Error setting up Server Management RBAC: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
} finally {
    if (isset($db)) {
        $db->disconnect();
    }
}