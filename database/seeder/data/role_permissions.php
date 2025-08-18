<?php

return [
    // Core System Roles
    'super-admin' => [
        // Core permissions
        'users.view',
        'users.create',
        'users.edit',
        'users.delete',
        'roles.view',
        'roles.create',
        'roles.edit',
        'roles.delete',
        'permissions.view',
        'permissions.create',
        'permissions.edit',
        'permissions.delete',
        'dashboard.access',
        'system.settings',
        'system.logs',
        'system.backup',

        // Migration permissions
        'migration.access',
        'migration.files.view',
        'migration.files.upload',
        'migration.files.deploy',
        'migration.files.integrity',
        'migration.files.diff',
        'migration.files.revert',
        'migration.files.delete',
        'migration.database.view',
        'migration.database.execute',
        'migration.database.integrity',
        'migration.database.schema',
        'migration.database.sync',
        'migration.database.rollback',
        'migration.settings.view',
        'migration.settings.edit',
        'migration.settings.backup',
        'migration.settings.scripts',
        'migration.logs.view',
        'migration.logs.clear',
        'migration.logs.export',
        'migration.history.view',
        'migration.files.bulk',
        'migration.scripts.execute',
        'migration.emergency.rollback',
        'migration.schedule',
        'migration.backup.create',
        'migration.backup.restore',
        'migration.backup.manage',

        // Server permissions
        'servers.view',
        'servers.create',
        'servers.edit',
        'servers.delete',
        'servers.start',
        'servers.stop',
        'servers.restart',
        'servers.console',
        'servers.stats',
        'servers.logs',
        'servers.monitor',
        'servers.files.view',
        'servers.files.edit',
        'servers.files.upload',
        'servers.files.download',
        'servers.files.delete',
        'servers.backup.create',
        'servers.backup.view',
        'servers.backup.restore',
        'servers.backup.delete',
        'servers.ports',
        'servers.firewall',
        'servers.database',
        'servers.ssh',
        'servers.software',
        'servers.updates',
    ],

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
    ],

    // Migration Panel Roles
    'migration-admin' => [
        // All migration permissions
        'migration.access',
        'migration.files.view',
        'migration.files.upload',
        'migration.files.deploy',
        'migration.files.integrity',
        'migration.files.diff',
        'migration.files.revert',
        'migration.files.delete',
        'migration.database.view',
        'migration.database.execute',
        'migration.database.integrity',
        'migration.database.schema',
        'migration.database.sync',
        'migration.database.rollback',
        'migration.settings.view',
        'migration.settings.edit',
        'migration.settings.backup',
        'migration.settings.scripts',
        'migration.logs.view',
        'migration.logs.clear',
        'migration.logs.export',
        'migration.history.view',
        'migration.files.bulk',
        'migration.scripts.execute',
        'migration.emergency.rollback',
        'migration.schedule',
        'migration.backup.create',
        'migration.backup.restore',
        'migration.backup.manage',
    ],

    'migration-operator' => [
        'migration.access',
        'migration.files.view',
        'migration.files.upload',
        'migration.files.deploy',
        'migration.files.integrity',
        'migration.files.diff',
        'migration.files.revert',
        'migration.database.view',
        'migration.database.execute',
        'migration.database.integrity',
        'migration.database.schema',
        'migration.database.sync',
        'migration.logs.view',
        'migration.history.view',
        'migration.backup.create',
        'migration.backup.restore'
    ],

    'migration-viewer' => [
        'migration.access',
        'migration.files.view',
        'migration.files.diff',
        'migration.database.view',
        'migration.database.schema',
        'migration.settings.view',
        'migration.logs.view',
        'migration.history.view'
    ],

    'db-migration-specialist' => [
        'migration.access',
        'migration.database.view',
        'migration.database.execute',
        'migration.database.integrity',
        'migration.database.schema',
        'migration.database.sync',
        'migration.database.rollback',
        'migration.logs.view',
        'migration.history.view',
        'migration.backup.create',
        'migration.backup.restore'
    ],

    // Server Management Roles
    'server-admin' => [
        // All server permissions
        'servers.view',
        'servers.create',
        'servers.edit',
        'servers.delete',
        'servers.start',
        'servers.stop',
        'servers.restart',
        'servers.console',
        'servers.stats',
        'servers.logs',
        'servers.monitor',
        'servers.files.view',
        'servers.files.edit',
        'servers.files.upload',
        'servers.files.download',
        'servers.files.delete',
        'servers.backup.create',
        'servers.backup.view',
        'servers.backup.restore',
        'servers.backup.delete',
        'servers.ports',
        'servers.firewall',
        'servers.database',
        'servers.ssh',
        'servers.software',
        'servers.updates',
    ],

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