<?php

return [
    // Core System Permissions
    'core' => [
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
        [
            'name' => 'Delete Users',
            'slug' => 'users.delete',
            'description' => 'Can delete users',
            'module' => 'users'
        ],

        // Role Management
        [
            'name' => 'View Roles',
            'slug' => 'roles.view',
            'description' => 'Can view role list and details',
            'module' => 'roles'
        ],
        [
            'name' => 'Create Roles',
            'slug' => 'roles.create',
            'description' => 'Can create new roles',
            'module' => 'roles'
        ],
        [
            'name' => 'Edit Roles',
            'slug' => 'roles.edit',
            'description' => 'Can edit existing roles',
            'module' => 'roles'
        ],
        [
            'name' => 'Delete Roles',
            'slug' => 'roles.delete',
            'description' => 'Can delete roles',
            'module' => 'roles'
        ],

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
        [
            'name' => 'View Logs',
            'slug' => 'system.logs',
            'description' => 'Can view system logs',
            'module' => 'system'
        ],
        [
            'name' => 'System Backup',
            'slug' => 'system.backup',
            'description' => 'Can create and manage system backups',
            'module' => 'system'
        ],
    ],

    // Migration Panel Permissions
    'migration' => [
        // Migration Panel Access
        [
            'name' => 'Access Migration Panel',
            'slug' => 'migration.access',
            'description' => 'Can access the migration panel interface',
            'module' => 'migration'
        ],

        // File Migration Management
        [
            'name' => 'View File Migrations',
            'slug' => 'migration.files.view',
            'description' => 'Can view file migration interface and status',
            'module' => 'migration'
        ],
        [
            'name' => 'Migration Upload Files',
            'slug' => 'migration.files.upload',
            'description' => 'Can upload files for migration',
            'module' => 'migration'
        ],
        [
            'name' => 'Deploy Files',
            'slug' => 'migration.files.deploy',
            'description' => 'Can deploy files to target systems',
            'module' => 'migration'
        ],
        [
            'name' => 'File Integrity Check',
            'slug' => 'migration.files.integrity',
            'description' => 'Can run file integrity checks',
            'module' => 'migration'
        ],
        [
            'name' => 'File Diff Comparison',
            'slug' => 'migration.files.diff',
            'description' => 'Can view file differences and comparisons',
            'module' => 'migration'
        ],
        [
            'name' => 'Revert File Changes',
            'slug' => 'migration.files.revert',
            'description' => 'Can revert file deployments',
            'module' => 'migration'
        ],
        [
            'name' => 'Delete Migration Files',
            'slug' => 'migration.files.delete',
            'description' => 'Can delete uploaded migration files',
            'module' => 'migration'
        ],

        // Database Migration Management
        [
            'name' => 'View Database Migrations',
            'slug' => 'migration.database.view',
            'description' => 'Can view database migration interface',
            'module' => 'migration'
        ],
        [
            'name' => 'Execute Database Migrations',
            'slug' => 'migration.database.execute',
            'description' => 'Can execute database migrations',
            'module' => 'migration'
        ],
        [
            'name' => 'Database Integrity Check',
            'slug' => 'migration.database.integrity',
            'description' => 'Can run database integrity checks',
            'module' => 'migration'
        ],
        [
            'name' => 'Database Schema Comparison',
            'slug' => 'migration.database.schema',
            'description' => 'Can compare database schemas',
            'module' => 'migration'
        ],
        [
            'name' => 'Database Sync',
            'slug' => 'migration.database.sync',
            'description' => 'Can synchronize database structures',
            'module' => 'migration'
        ],
        [
            'name' => 'Rollback Database Changes',
            'slug' => 'migration.database.rollback',
            'description' => 'Can rollback database migrations',
            'module' => 'migration'
        ],

        // Migration Settings
        [
            'name' => 'View Migration Settings',
            'slug' => 'migration.settings.view',
            'description' => 'Can view migration configuration settings',
            'module' => 'migration'
        ],
        [
            'name' => 'Edit Migration Settings',
            'slug' => 'migration.settings.edit',
            'description' => 'Can modify migration configuration settings',
            'module' => 'migration'
        ],
        [
            'name' => 'Manage Backup Paths',
            'slug' => 'migration.settings.backup',
            'description' => 'Can configure backup storage paths',
            'module' => 'migration'
        ],
        [
            'name' => 'Configure Scripts',
            'slug' => 'migration.settings.scripts',
            'description' => 'Can configure migration script paths',
            'module' => 'migration'
        ],

        // Migration Monitoring & Logs
        [
            'name' => 'View Migration Logs',
            'slug' => 'migration.logs.view',
            'description' => 'Can view migration operation logs',
            'module' => 'migration'
        ],
        [
            'name' => 'Clear Migration Logs',
            'slug' => 'migration.logs.clear',
            'description' => 'Can clear migration log files',
            'module' => 'migration'
        ],
        [
            'name' => 'Export Migration Logs',
            'slug' => 'migration.logs.export',
            'description' => 'Can export migration logs',
            'module' => 'migration'
        ],
        [
            'name' => 'View Migration History',
            'slug' => 'migration.history.view',
            'description' => 'Can view migration history and previous deployments',
            'module' => 'migration'
        ],

        // Advanced Migration Operations
        [
            'name' => 'Bulk File Operations',
            'slug' => 'migration.files.bulk',
            'description' => 'Can perform bulk file operations',
            'module' => 'migration'
        ],
        [
            'name' => 'Custom Script Execution',
            'slug' => 'migration.scripts.execute',
            'description' => 'Can execute custom migration scripts',
            'module' => 'migration'
        ],
        [
            'name' => 'Emergency Rollback',
            'slug' => 'migration.emergency.rollback',
            'description' => 'Can perform emergency rollbacks',
            'module' => 'migration'
        ],
        [
            'name' => 'Migration Scheduling',
            'slug' => 'migration.schedule',
            'description' => 'Can schedule automatic migrations',
            'module' => 'migration'
        ],

        // Migration Backups
        [
            'name' => 'Create Migration Backups',
            'slug' => 'migration.backup.create',
            'description' => 'Can create backups before migrations',
            'module' => 'migration'
        ],
        [
            'name' => 'Restore from Backups',
            'slug' => 'migration.backup.restore',
            'description' => 'Can restore from migration backups',
            'module' => 'migration'
        ],
        [
            'name' => 'Manage Migration Backups',
            'slug' => 'migration.backup.manage',
            'description' => 'Can manage migration backup files',
            'module' => 'migration'
        ],
    ],

    // Server Management Permissions
    'servers' => [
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
            'name' => 'Server Upload Files',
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
    ]
];