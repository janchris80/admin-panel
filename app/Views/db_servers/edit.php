<?php

$active = 'db_servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Database Server</h1>
            <p class="text-gray-600 mt-1">Update database server configuration and settings</p>
        </div>
        <div class="flex space-x-3">
            <a href="/db-servers/<?= $dbServer->id ?>"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                View Details
            </a>
            <a href="/db-servers"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Database Servers
            </a>
        </div>
    </div>

    <!-- Edit Database Server Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Database Server Information</h3>
        </div>

        <form method="POST" action="/db-servers/<?= $dbServer->id ?>" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>

            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Database Server Name
                        *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= ($dbServer->name) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Production MySQL Server">
                </div>

                <div>
                    <label for="physical_server_id" class="block text-sm font-medium text-gray-700 mb-2">Physical
                        Server</label>
                    <select id="physical_server_id" name="physical_server_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Select a physical server (optional)</option>
                        <?php
                        foreach ($physicalServers as $server): ?>
                            <option value="<?= $server->id ?>" <?= $dbServer->physical_server_id == $server->id ? 'selected' : '' ?>>
                                <?= ($server->name) ?> (<?= ($server->host) ?>)
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Connection Details -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="host" class="block text-sm font-medium text-gray-700 mb-2">Host/IP Address *</label>
                    <input type="text" id="host" name="host" required
                           value="<?= ($dbServer->host) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="192.168.1.100 or db.example.com">
                </div>

                <div>
                    <label for="db_type" class="block text-sm font-medium text-gray-700 mb-2">Database Type *</label>
                    <select id="db_type" name="db_type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            onchange="updateDefaultPort()">
                        <?php
                        foreach ($dbTypes as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $dbServer->db_type === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700 mb-2">Port *</label>
                    <input type="number" id="port" name="port" required min="1" max="65535"
                           value="<?= $dbServer->port ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="3306">
                </div>
            </div>

            <!-- Authentication -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                    <input type="text" id="username" name="username" required
                           value="<?= ($dbServer->username) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., root, postgres">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Leave empty to keep current password">
                    <p class="mt-1 text-sm text-gray-500">Leave empty if no change needed</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="database_name" class="block text-sm font-medium text-gray-700 mb-2">Default Database
                        Name</label>
                    <input type="text" id="database_name" name="database_name"
                           value="<?= ($dbServer->database_name ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., main_db, application">
                </div>

                <div>
                    <label for="connection_string" class="block text-sm font-medium text-gray-700 mb-2">Custom
                        Connection String</label>
                    <input type="text" id="connection_string" name="connection_string"
                           value="<?= ($dbServer->connection_string ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="Optional custom connection string">
                    <p class="mt-1 text-sm text-gray-500">Override auto-generated connection string</p>
                </div>
            </div>

            <!-- Server Classification -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <?php
                        foreach ($statusOptions as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $dbServer->status === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="environment" class="block text-sm font-medium text-gray-700 mb-2">Environment</label>
                    <select id="environment" name="environment"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <?php
                        foreach ($environmentOptions as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $dbServer->environment === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="version" class="block text-sm font-medium text-gray-700 mb-2">Database Version</label>
                    <input type="text" id="version" name="version"
                           value="<?= ($dbServer->version ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 8.0.33, 14.9">
                </div>
            </div>

            <!-- Database Configuration -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label for="engine" class="block text-sm font-medium text-gray-700 mb-2">Storage Engine</label>
                    <input type="text" id="engine" name="engine"
                           value="<?= ($dbServer->engine ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., InnoDB, MyISAM">
                </div>

                <div>
                    <label for="character_set" class="block text-sm font-medium text-gray-700 mb-2">Character
                        Set</label>
                    <input type="text" id="character_set" name="character_set"
                           value="<?= ($dbServer->character_set ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., utf8mb4, latin1">
                </div>

                <div>
                    <label for="timezone" class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                    <input type="text" id="timezone" name="timezone"
                           value="<?= ($dbServer->timezone ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., UTC, America/New_York">
                </div>

                <div>
                    <label for="max_connections" class="block text-sm font-medium text-gray-700 mb-2">Max
                        Connections</label>
                    <input type="number" id="max_connections" name="max_connections" min="1"
                           value="<?= $dbServer->max_connections ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 100">
                </div>
            </div>

            <!-- Storage Configuration -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="data_directory" class="block text-sm font-medium text-gray-700 mb-2">Data
                        Directory</label>
                    <input type="text" id="data_directory" name="data_directory"
                           value="<?= ($dbServer->data_directory ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="/var/lib/mysql">
                </div>

                <div>
                    <label for="allocated_storage_gb" class="block text-sm font-medium text-gray-700 mb-2">Allocated
                        Storage (GB)</label>
                    <input type="number" id="allocated_storage_gb" name="allocated_storage_gb" min="1"
                           value="<?= $dbServer->allocated_storage_gb ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 100">
                </div>

                <div>
                    <label for="allowed_ips" class="block text-sm font-medium text-gray-700 mb-2">Allowed IP
                        Addresses</label>
                    <?php
                    $allowedIpsArray = $dbServer->getAllowedIpsArray();
                    $allowedIpsString = implode(', ', $allowedIpsArray);
                    ?>
                    <input type="text" id="allowed_ips" name="allowed_ips"
                           value="<?= ($allowedIpsString) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                           placeholder="192.168.1.0/24, 10.0.0.1 (comma-separated)">
                    <p class="mt-1 text-sm text-gray-500">IP addresses or CIDR blocks allowed to connect</p>
                </div>
            </div>

            <!-- Security and Features -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Security & Features</h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center">
                        <input type="checkbox" id="ssl_enabled" name="ssl_enabled" value="1"
                            <?= $dbServer->ssl_enabled ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                               onchange="toggleSslConfig()">
                        <label for="ssl_enabled" class="ml-2 block text-sm text-gray-900">
                            Enable SSL/TLS encryption
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="backup_enabled" name="backup_enabled" value="1"
                            <?= $dbServer->backup_enabled ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="backup_enabled" class="ml-2 block text-sm text-gray-900">
                            Enable automated backups
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="integrity_check_enabled" name="integrity_check_enabled" value="1"
                            <?= $dbServer->integrity_check_enabled ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="integrity_check_enabled" class="ml-2 block text-sm text-gray-900">
                            Enable integrity monitoring
                        </label>
                    </div>
                </div>
            </div>

            <!-- SSL Configuration -->
            <div id="ssl_config" class="border-t border-gray-200 pt-6 <?= $dbServer->ssl_enabled ? '' : 'hidden' ?>">
                <h4 class="text-md font-medium text-gray-900 mb-4">SSL Configuration</h4>

                <?php
                $sslConfig = $dbServer->getSslConfigArray(); ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="ssl_cert_path" class="block text-sm font-medium text-gray-700 mb-2">Certificate
                            Path</label>
                        <input type="text" id="ssl_cert_path" name="ssl_cert_path"
                               value="<?= ($sslConfig['cert_path'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder="/path/to/cert.pem">
                    </div>

                    <div>
                        <label for="ssl_key_path" class="block text-sm font-medium text-gray-700 mb-2">Private Key
                            Path</label>
                        <input type="text" id="ssl_key_path" name="ssl_key_path"
                               value="<?= ($sslConfig['key_path'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder="/path/to/key.pem">
                    </div>

                    <div>
                        <label for="ssl_ca_path" class="block text-sm font-medium text-gray-700 mb-2">CA Certificate
                            Path</label>
                        <input type="text" id="ssl_ca_path" name="ssl_ca_path"
                               value="<?= ($sslConfig['ca_path'] ?? '') ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder="/path/to/ca.pem">
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Additional Information</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="description"
                               class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                  placeholder="What is this database server used for?"><?= ($dbServer->description ?? '') ?></textarea>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                  placeholder="Additional notes or comments"><?= ($dbServer->notes ?? '') ?></textarea>
                    </div>
                </div>

                <div>
                    <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                    <?php
                    $tagsArray = $dbServer->getTagsArray();
                    $tagsString = implode(', ', $tagsArray);
                    ?>
                    <input type="text" id="tags" name="tags"
                           value="<?= ($tagsString) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="production, critical, backup (comma-separated)">
                    <p class="mt-1 text-sm text-gray-500">Add tags to categorize and filter your database servers</p>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/db-servers"
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Update Database Server
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Auto-update port based on database type
    function updateDefaultPort() {
        const dbType = document.getElementById('db_type').value;
        const portField = document.getElementById('port');
        const defaultPorts = <?= json_encode($defaultPorts) ?>;

        if (defaultPorts[dbType] && confirm('Update port to default for ' + dbType + '?')) {
            portField.value = defaultPorts[dbType] || '';
        }
    }

    // Toggle SSL configuration section
    function toggleSslConfig() {
        const sslEnabled = document.getElementById('ssl_enabled').checked;
        const sslConfig = document.getElementById('ssl_config');

        if (sslEnabled) {
            sslConfig.classList.remove('hidden');
        } else {
            sslConfig.classList.add('hidden');
        }
    }

    // Initialize SSL config visibility on page load
    document.addEventListener('DOMContentLoaded', function () {
        toggleSslConfig();
    });
</script>