<?php

$active = 'migration_settings';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Migration Panel</h1>
            <p class="text-gray-600 mt-1">Manage file and database deployments</p>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8">
            <a href="/migration-panel/files"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-file-code mr-2"></i>Files
            </a>
            <a href="/migration-panel/database"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-database mr-2"></i>Database
            </a>
            <a href="/migration-panel/settings"
               class="border-blue-500 text-blue-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-cog mr-2"></i>Settings
            </a>
            <a href="/migration-panel/logs"
               class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-list mr-2"></i>Logs
            </a>
        </nav>
    </div>

    <!-- Settings Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- File Settings -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-file-code text-blue-600 mr-2"></i>
                    File Migration Settings
                </h3>
            </div>
            <form class="p-6 space-y-6">
                <div>
                    <label for="file_backup_path" class="block text-sm font-medium text-gray-700 mb-2">Backup Storage
                        Path</label>
                    <input type="text" id="file_backup_path" name="file_backup_path"
                           value="<?= ($settings['file_backup_path']) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/var/backups/migrations/files/">
                    <p class="mt-1 text-sm text-gray-500">Directory where file backups will be stored</p>
                </div>

                <div>
                    <label for="temp_upload_path" class="block text-sm font-medium text-gray-700 mb-2">Temporary Upload
                        Path</label>
                    <input type="text" id="temp_upload_path" name="temp_upload_path"
                           value="<?= ($settings['temp_upload_path']) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/tmp/migration_uploads/">
                    <p class="mt-1 text-sm text-gray-500">Temporary directory for uploaded files</p>
                </div>

                <div>
                    <label for="file_retention_days" class="block text-sm font-medium text-gray-700 mb-2">File Retention
                        (Days)</label>
                    <input type="number" id="file_retention_days" name="file_retention_days" min="1" max="365"
                           value="<?= $settings['file_retention_days'] ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="30">
                    <p class="mt-1 text-sm text-gray-500">How long to keep backup files</p>
                </div>

                <div>
                    <label for="max_file_size" class="block text-sm font-medium text-gray-700 mb-2">Max Upload Size
                        (MB)</label>
                    <input type="number" id="max_file_size" name="max_file_size" min="1" max="1024"
                           value="100"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="100">
                    <p class="mt-1 text-sm text-gray-500">Maximum file size for uploads</p>
                </div>

                <div>
                    <label for="allowed_extensions" class="block text-sm font-medium text-gray-700 mb-2">Allowed File
                        Extensions</label>
                    <input type="text" id="allowed_extensions" name="allowed_extensions"
                           value="php,html,css,js,json,xml,yml,yaml,txt,md"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="php,html,css,js,json">
                    <p class="mt-1 text-sm text-gray-500">Comma-separated list of allowed file extensions</p>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="auto_backup_files" name="auto_backup_files" checked
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="auto_backup_files" class="ml-2 block text-sm text-gray-900">
                        Automatically backup files before deployment
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="verify_after_deploy" name="verify_after_deploy" checked
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="verify_after_deploy" class="ml-2 block text-sm text-gray-900">
                        Verify file integrity after deployment
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Save File Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Database Settings -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <i class="fas fa-database text-purple-600 mr-2"></i>
                    Database Migration Settings
                </h3>
            </div>
            <form class="p-6 space-y-6">
                <div>
                    <label for="db_backup_path" class="block text-sm font-medium text-gray-700 mb-2">Database Backup
                        Path</label>
                    <input type="text" id="db_backup_path" name="db_backup_path"
                           value="<?= ($settings['db_backup_path']) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/var/backups/migrations/database/">
                    <p class="mt-1 text-sm text-gray-500">Directory where database backups will be stored</p>
                </div>

                <div>
                    <label for="connection_timeout" class="block text-sm font-medium text-gray-700 mb-2">Connection
                        Timeout (seconds)</label>
                    <input type="number" id="connection_timeout" name="connection_timeout" min="5" max="300"
                           value="<?= $settings['connection_timeout'] ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="30">
                    <p class="mt-1 text-sm text-gray-500">Database connection timeout</p>
                </div>

                <div>
                    <label for="query_timeout" class="block text-sm font-medium text-gray-700 mb-2">Query Timeout
                        (seconds)</label>
                    <input type="number" id="query_timeout" name="query_timeout" min="10" max="3600"
                           value="300"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="300">
                    <p class="mt-1 text-sm text-gray-500">Maximum time for long-running queries</p>
                </div>

                <div>
                    <label for="backup_retention_days" class="block text-sm font-medium text-gray-700 mb-2">Backup
                        Retention (Days)</label>
                    <input type="number" id="backup_retention_days" name="backup_retention_days" min="1" max="365"
                           value="14"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="14">
                    <p class="mt-1 text-sm text-gray-500">How long to keep database backups</p>
                </div>

                <div>
                    <label for="integrity_check_interval" class="block text-sm font-medium text-gray-700 mb-2">Integrity
                        Check Interval</label>
                    <select id="integrity_check_interval" name="integrity_check_interval"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="manual">Manual Only</option>
                        <option value="hourly">Every Hour</option>
                        <option value="daily" selected>Daily</option>
                        <option value="weekly">Weekly</option>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">How often to run automatic integrity checks</p>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="auto_backup_before_migration" name="auto_backup_before_migration"
                        <?= $settings['auto_backup_before_migration'] ? 'checked' : '' ?>
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="auto_backup_before_migration" class="ml-2 block text-sm text-gray-900">
                        Automatically backup database before migration
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="validate_foreign_keys" name="validate_foreign_keys" checked
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <label for="validate_foreign_keys" class="ml-2 block text-sm text-gray-900">
                        Validate foreign key constraints
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Save Database Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Paths Section -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                <i class="fas fa-terminal text-green-600 mr-2"></i>
                Script Configuration
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="file_integrity_script" class="block text-sm font-medium text-gray-700 mb-2">File
                        Integrity Script Path</label>
                    <input type="text" id="file_integrity_script" name="file_integrity_script"
                           value="<?= ($settings['script_paths']['file_integrity']) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/scripts/integrity/file_integrity_check.php">
                    <p class="mt-1 text-sm text-gray-500">Path to file integrity check script</p>
                </div>

                <div>
                    <label for="db_integrity_script" class="block text-sm font-medium text-gray-700 mb-2">Database
                        Integrity Script Path</label>
                    <input type="text" id="db_integrity_script" name="db_integrity_script"
                           value="<?= ($settings['script_paths']['db_integrity']) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/scripts/integrity/db_integrity_check.php">
                    <p class="mt-1 text-sm text-gray-500">Path to database integrity check script</p>
                </div>

                <div>
                    <label for="deployment_script" class="block text-sm font-medium text-gray-700 mb-2">Deployment
                        Script Path</label>
                    <input type="text" id="deployment_script" name="deployment_script"
                           value="/scripts/migration/deploy_files.php"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/scripts/migration/deploy_files.php">
                    <p class="mt-1 text-sm text-gray-500">Path to file deployment script</p>
                </div>

                <div>
                    <label for="rollback_script" class="block text-sm font-medium text-gray-700 mb-2">Rollback Script
                        Path</label>
                    <input type="text" id="rollback_script" name="rollback_script"
                           value="/scripts/migration/rollback.php"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/scripts/migration/rollback.php">
                    <p class="mt-1 text-sm text-gray-500">Path to rollback script</p>
                </div>
            </div>

            <div class="mt-6 flex space-x-4">
                <button type="button"
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                    <i class="fas fa-check mr-2"></i>
                    Test Script Paths
                </button>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Save Script Settings
                </button>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                System Information
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <dt class="text-sm font-medium text-gray-500">PHP Version</dt>
                    <dd class="mt-1 text-sm text-gray-900"><?= phpversion() ?></dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Upload Max Filesize</dt>
                    <dd class="mt-1 text-sm text-gray-900"><?= ini_get('upload_max_filesize') ?></dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Max Execution Time</dt>
                    <dd class="mt-1 text-sm text-gray-900"><?= ini_get('max_execution_time') ?>s</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Memory Limit</dt>
                    <dd class="mt-1 text-sm text-gray-900"><?= ini_get('memory_limit') ?></dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Disk Space (Temp)</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?php
                        $bytes = disk_free_space('/tmp');
                        echo $bytes ? round($bytes / 1024 / 1024 / 1024, 2) . ' GB' : 'Unknown';
                        ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Server Time</dt>
                    <dd class="mt-1 text-sm text-gray-900"><?= date('Y-m-d H:i:s T') ?></dd>
                </div>
            </div>
        </div>
    </div>
</div>