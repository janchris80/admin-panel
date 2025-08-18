<?php

return [
    // Core System Roles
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

    // Migration Panel Roles
    [
        'name' => 'Migration Administrator',
        'slug' => 'migration-admin',
        'description' => 'Full migration panel access with all operations',
        'is_system' => false
    ],
    [
        'name' => 'Migration Operator',
        'slug' => 'migration-operator',
        'description' => 'Can deploy files and run migrations',
        'is_system' => false
    ],
    [
        'name' => 'Migration Viewer',
        'slug' => 'migration-viewer',
        'description' => 'Read-only access to migration panel',
        'is_system' => false
    ],
    [
        'name' => 'Database Migration Specialist',
        'slug' => 'db-migration-specialist',
        'description' => 'Specialized in database migrations only',
        'is_system' => false
    ],

    // Server Management Roles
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