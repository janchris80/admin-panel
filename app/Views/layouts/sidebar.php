<?php

use AppOld\Helpers\PermissionHelper;

$active = $active ?? 'dashboard';
?>

<aside id="default-sidebar"
       class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0 border-r border-gray-200"
       aria-label="Sidebar">
    <div class="h-full py-4 overflow-y-auto bg-white shadow-lg flex flex-col">
        <ul class="flex-1 space-y-2.5 font-medium">
            <li class="border-b border-gray-200 mb-4">
                <a href="/" class="sm:py-6 py-4 grid place-items-center">
                    <div class="h-12 w-12 bg-blue-600 rounded-lg flex items-center justify-center shadow-md">
                        <i class="fas fa-shield-alt text-white text-2xl"></i>
                    </div>
                </a>
            </li>

            <li class="px-4">
                <a href="/dashboard"
                   class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "dashboard" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                    <i class="fas fa-tachometer-alt w-5 h-5 mr-3 <?= $active === "dashboard" ? "text-blue-600" : "text-gray-500" ?>"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            <?php
            if (PermissionHelper::hasPermission('users.view')): ?>
                <li class="px-4">
                    <a href="/users"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "users" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-users w-5 h-5 mr-3 <?= $active === "users" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Users</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('servers.view')): ?>
                <li class="px-4">
                    <a href="/servers"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "servers" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-server w-5 h-5 mr-3 <?= $active === "servers" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Servers</span>
                        <!--<span class="ml-auto inline-flex items-center justify-center w-5 h-5 text-xs font-bold rounded-full bg-red-500 text-white">1</span>-->
                    </a>
                </li>

                <li class="px-4">
                    <a href="/systems"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "systems" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-cube w-5 h-5 mr-3 <?= $active === "systems" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Systems</span>
                    </a>
                </li>

                <li class="px-4">
                    <a href="/db-servers"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "db_servers" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-database w-5 h-5 mr-3 <?= $active === "db_servers" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Database Servers</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('files.view')): ?>
                <li class="px-4">
                    <a href="/file-comparison"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "file_comparison" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-file-code w-5 h-5 mr-3 <?= $active === "file_comparison" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">File Comparison</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('notifications.view')): ?>
                <li class="px-4">
                    <a href="/notifications"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "notifications" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-bell w-5 h-5 mr-3 <?= $active === "notifications" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Notifications</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('system.view')): ?>
                <li class="px-4">
                    <a href="/system-search"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "system_search" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-search w-5 h-5 mr-3 <?= $active === "system_search" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">System Search</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('permissions.view')): ?>
                <li class="px-4">
                    <a href="/permissions"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "permissions" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-shield-alt w-5 h-5 mr-3 <?= $active === "permissions" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Permissions</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('roles.view')): ?>
                <li class="px-4">
                    <a href="/roles"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "roles" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-user-tag w-5 h-5 mr-3 <?= $active === "roles" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Roles</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('users.view')): ?>
                <li class="px-4">
                    <a href="/user-role"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "user_role" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-users-cog w-5 h-5 mr-3 <?= $active === "user_role" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">User-Role Management</span>
                    </a>
                </li>
            <?php
            endif; ?>

            <?php
            if (PermissionHelper::hasPermission('migration.access')): ?>
                <li class="px-4">
                    <button class="flex items-center w-full py-3 px-3 rounded-lg group transition-all duration-200 <?= str_starts_with(
                        $active,
                        'migration_'
                    ) ? "bg-blue-100 text-blue-700" : "text-gray-700 hover:bg-gray-100" ?>"
                            onclick="toggleMigrationMenu()">
                        <i class="fas fa-exchange-alt w-5 h-5 mr-3 <?= str_starts_with(
                            $active,
                            'migration_'
                        ) ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Migration Panel</span>
                        <i class="fas fa-chevron-right ml-auto transform transition-transform <?= str_starts_with(
                            $active,
                            'migration_'
                        ) ? "rotate-90" : "" ?>" id="migration-chevron"></i>
                    </button>

                    <div id="migration-submenu"
                         class="<?= str_starts_with($active, 'migration_') ? '' : 'hidden' ?> ml-8 mt-2 space-y-1">
                        <a href="/migration-panel/files"
                           class="flex items-center py-2 px-3 rounded-lg text-sm <?= $active === "migration_files" ? "bg-blue-100 text-blue-700" : "text-gray-600 hover:bg-gray-100" ?>">
                            <i class="fas fa-file-code w-4 h-4 mr-2"></i>
                            Files
                        </a>
                        <a href="/migration-panel/database"
                           class="flex items-center py-2 px-3 rounded-lg text-sm <?= $active === "migration_database" ? "bg-blue-100 text-blue-700" : "text-gray-600 hover:bg-gray-100" ?>">
                            <i class="fas fa-database w-4 h-4 mr-2"></i>
                            Database
                        </a>
                        <a href="/migration-panel/settings"
                           class="flex items-center py-2 px-3 rounded-lg text-sm <?= $active === "migration_settings" ? "bg-blue-100 text-blue-700" : "text-gray-600 hover:bg-gray-100" ?>">
                            <i class="fas fa-cog w-4 h-4 mr-2"></i>
                            Settings
                        </a>
                        <a href="/migration-panel/logs"
                           class="flex items-center py-2 px-3 rounded-lg text-sm <?= $active === "migration_logs" ? "bg-blue-100 text-blue-700" : "text-gray-600 hover:bg-gray-100" ?>">
                            <i class="fas fa-list w-4 h-4 mr-2"></i>
                            Logs
                        </a>
                    </div>
                </li>

                <li class="px-4">
                    <a href="/backups"
                       class="flex items-center py-3 px-3 rounded-lg group transition-all duration-200 <?= $active === "backups" ? "bg-blue-100 text-blue-700 border-r-2 border-blue-600" : "text-gray-700 hover:bg-gray-100 hover:text-gray-900" ?>">
                        <i class="fas fa-download w-5 h-5 mr-3 <?= $active === "backups" ? "text-blue-600" : "text-gray-500" ?>"></i>
                        <span class="font-medium">Backups</span>
                    </a>
                </li>
            <?php
            endif; ?>
        </ul>

        <div class="px-4 py-3 border-t border-gray-200">
            <p class="text-xs text-gray-500 text-center">&copy; <?php
                echo date('Y'); ?> Admin Panel</p>
        </div>
    </div>

    <script>
        function toggleMigrationMenu() {
            const submenu = document.getElementById('migration-submenu');
            const chevron = document.getElementById('migration-chevron');

            submenu.classList.toggle('hidden');
            chevron.classList.toggle('rotate-90');
        }
    </script>
</aside>