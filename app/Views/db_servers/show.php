<?php

$active = 'db_servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($dbServer->name) ?></h1>
            <p class="text-gray-600 mt-1">Database server details and management options</p>
        </div>
        <div class="flex space-x-3">
            <a href="/db-servers/<?= $dbServer->id ?>/test-connection"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-plug mr-2"></i>
                Test Connection
            </a>
            <?php
            if ($dbServer->backup_enabled): ?>
                <a href="/db-servers/<?= $dbServer->id ?>/backup"
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    Backup Now
                </a>
            <?php
            endif; ?>
            <a href="/db-servers/<?= $dbServer->id ?>/edit"
               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit Server
            </a>
            <a href="/db-servers"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Database Servers
            </a>
        </div>
    </div>

    <!-- Database Server Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <?php
                    $statusColors = [
                        'online' => 'bg-green-100 text-green-800',
                        'offline' => 'bg-red-100 text-red-800',
                        'maintenance' => 'bg-yellow-100 text-yellow-800',
                        'error' => 'bg-red-100 text-red-800'
                    ];
                    $statusColor = $statusColors[$dbServer->status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $statusColor ?>">
                        <?php
                        if ($dbServer->status === 'online'): ?>
                            <i class="fas fa-circle text-green-400 mr-2"></i>
                        <?php
                        elseif ($dbServer->status === 'offline'): ?>
                            <i class="fas fa-circle text-red-400 mr-2"></i>
                        <?php
                        elseif ($dbServer->status === 'maintenance'): ?>
                            <i class="fas fa-tools text-yellow-400 mr-2"></i>
                        <?php
                        else: ?>
                            <i class="fas fa-times-circle text-red-400 mr-2"></i>
                        <?php
                        endif; ?>
                        <?= ucfirst($dbServer->status) ?>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Server Status</h3>
                </div>
            </div>
        </div>

        <!-- Integrity Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <?php
                    $integrityColors = [
                        'ok' => 'bg-green-100 text-green-800',
                        'warning' => 'bg-yellow-100 text-yellow-800',
                        'error' => 'bg-red-100 text-red-800',
                        'unknown' => 'bg-gray-100 text-gray-800'
                    ];
                    $integrityColor = $integrityColors[$dbServer->integrity_status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $integrityColor ?>">
                        <?php
                        if ($dbServer->integrity_status === 'ok'): ?>
                            <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                        <?php
                        elseif ($dbServer->integrity_status === 'warning'): ?>
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-2"></i>
                        <?php
                        elseif ($dbServer->integrity_status === 'error'): ?>
                            <i class="fas fa-shield-alt text-red-400 mr-2"></i>
                        <?php
                        else: ?>
                            <i class="fas fa-question-circle text-gray-400 mr-2"></i>
                        <?php
                        endif; ?>
                        <?= ucfirst($dbServer->integrity_status) ?>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Integrity</h3>
                    <p class="text-sm text-gray-500">
                        <?php
                        if ($dbServer->last_integrity_check): ?>
                            <?= \AppOld\Helpers\TimeHelper::timeAgo($dbServer->last_integrity_check) ?>
                        <?php
                        else: ?>
                            Never checked
                        <?php
                        endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Database Type -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-database text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Database Type</p>
                    <p class="text-lg font-bold text-gray-900"><?= strtoupper($dbServer->db_type) ?></p>
                    <?php
                    if ($dbServer->version): ?>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($dbServer->version) ?></p>
                    <?php
                    endif; ?>
                </div>
            </div>
        </div>

        <!-- Storage Usage -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-indigo-100 rounded-lg">
                    <i class="fas fa-hdd text-indigo-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Storage</p>
                    <?php
                    if ($dbServer->allocated_storage_gb): ?>
                        <p class="text-lg font-bold text-gray-900">
                            <?= $dbServer->used_storage_gb ?? 0 ?>/<?= $dbServer->allocated_storage_gb ?> GB
                        </p>
                        <p class="text-sm text-gray-500"><?= $dbServer->getStorageUsagePercentage() ?>% used</p>
                    <?php
                    else: ?>
                        <p class="text-lg font-bold text-gray-900">Not configured</p>
                    <?php
                    endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Status Update -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                <p class="text-sm text-gray-500">Update server status or perform checks</p>
            </div>

            <!-- Quick Status Update Form -->
            <form method="POST" action="/db-servers/<?= $dbServer->id ?>/status" class="flex items-center space-x-2">
                <?= \AppOld\Helpers\CSRF::getTokenField() ?>
                <select name="status"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php
                    foreach (\AppOld\Models\DbServer::getStatusOptions() as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $dbServer->status === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php
                    endforeach; ?>
                </select>
                <button type="submit"
                        class="px-3 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Update Status
                </button>
            </form>
        </div>
    </div>

    <!-- Database Server Information Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Connection Information -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Connection Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Server Name</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->name) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Host:Port</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= htmlspecialchars($dbServer->host) ?>
                            :<?= $dbServer->port ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Database Type</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= strtoupper($dbServer->db_type) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Username</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= htmlspecialchars(
                                $dbServer->username
                            ) ?></dd>
                    </div>
                </div>

                <?php
                if ($dbServer->database_name): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Default Database</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= htmlspecialchars(
                                $dbServer->database_name
                            ) ?></dd>
                    </div>
                <?php
                endif; ?>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Connection String</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-2 rounded"><?= htmlspecialchars(
                            $dbServer->getConnectionString()
                        ) ?></dd>
                </div>

                <?php
                if ($physicalServer): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Physical Server</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="/servers/<?= $physicalServer->id ?>" class="text-blue-600 hover:text-blue-900">
                                <?= htmlspecialchars($physicalServer->name) ?>
                            </a>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($physicalServer->host) ?></div>
                        </dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>

        <!-- Database Configuration -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Database Configuration</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Environment</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <?= ucfirst($dbServer->environment) ?>
                            </span>
                        </dd>
                    </div>

                    <?php
                    if ($dbServer->version): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Version</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->version) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($dbServer->engine): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Storage Engine</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->engine) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($dbServer->character_set): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Character Set</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars(
                                    $dbServer->character_set
                                ) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($dbServer->timezone): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Timezone</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->timezone) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($dbServer->max_connections): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Max Connections</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= $dbServer->max_connections ?></dd>
                        </div>
                    <?php
                    endif; ?>
                </div>

                <?php
                if ($dbServer->data_directory): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Data Directory</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-2 rounded"><?= htmlspecialchars(
                                $dbServer->data_directory
                            ) ?></dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>
    </div>

    <!-- Security and Monitoring -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Security Configuration -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Security & Features</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">SSL Encryption</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $dbServer->ssl_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= $dbServer->ssl_enabled ? 'Enabled' : 'Disabled' ?>
                            </span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Backups</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $dbServer->backup_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= $dbServer->backup_enabled ? 'Enabled' : 'Disabled' ?>
                            </span>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500">Integrity Monitoring</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $dbServer->integrity_check_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                                <?= $dbServer->integrity_check_enabled ? 'Enabled' : 'Disabled' ?>
                            </span>
                        </dd>
                    </div>
                </div>

                <?php
                $allowedIps = $dbServer->getAllowedIpsArray(); ?>
                <?php
                if (!empty($allowedIps)): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Allowed IP Addresses</dt>
                        <dd class="mt-1">
                            <div class="flex flex-wrap gap-1">
                                <?php
                                foreach ($allowedIps as $ip): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 font-mono">
                                    <?= htmlspecialchars(trim($ip)) ?>
                                </span>
                                <?php
                                endforeach; ?>
                            </div>
                        </dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>

        <!-- Monitoring Information -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Monitoring & Maintenance</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Connection Test</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?php
                        if ($dbServer->last_ping): ?>
                            <?= date('M j, Y g:i A', strtotime($dbServer->last_ping)) ?>
                            <span class="text-gray-500">(<?= \AppOld\Helpers\TimeHelper::timeAgo(
                                    $dbServer->last_ping
                                ) ?>)</span>
                        <?php
                        else: ?>
                            Never tested
                        <?php
                        endif; ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Backup</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?php
                        if ($dbServer->last_backup): ?>
                            <?= date('M j, Y g:i A', strtotime($dbServer->last_backup)) ?>
                            <span class="text-gray-500">(<?= \AppOld\Helpers\TimeHelper::timeAgo($dbServer->last_backup) ?>)</span>
                            <?php
                            if ($dbServer->isBackupOverdue()): ?>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 ml-2">
                                    Overdue
                                </span>
                            <?php
                            endif; ?>
                        <?php
                        else: ?>
                            No backup recorded
                        <?php
                        endif; ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?= date('M j, Y g:i A', strtotime($dbServer->created_at)) ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?= date('M j, Y g:i A', strtotime($dbServer->updated_at)) ?>
                    </dd>
                </div>

                <?php
                $tags = $dbServer->getTagsArray(); ?>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tags</dt>
                    <dd class="mt-1">
                        <?php
                        if (!empty($tags)): ?>
                            <div class="flex flex-wrap gap-1">
                                <?php
                                foreach ($tags as $tag): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-tag mr-1"></i>
                                        <?= htmlspecialchars(trim($tag)) ?>
                                    </span>
                                <?php
                                endforeach; ?>
                            </div>
                        <?php
                        else: ?>
                            <p class="text-sm text-gray-500">No tags assigned</p>
                        <?php
                        endif; ?>
                    </dd>
                </div>

                <?php
                if ($dbServer->description): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->description) ?></dd>
                    </div>
                <?php
                endif; ?>

                <?php
                if ($dbServer->notes): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($dbServer->notes) ?></dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Database Operations</h3>
        </div>
        <div class="p-6">
            <div class="flex flex-wrap gap-3">
                <a href="/db-servers/<?= $dbServer->id ?>/test-connection"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-plug mr-2"></i>
                    Test Connection
                </a>

                <?php
                if ($dbServer->backup_enabled): ?>
                    <a href="/db-servers/<?= $dbServer->id ?>/backup"
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Backup Database
                    </a>
                <?php
                endif; ?>

                <a href="/db-servers/<?= $dbServer->id ?>/edit"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Server
                </a>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors"
                        disabled>
                    <i class="fas fa-chart-line mr-2"></i>
                    Performance Metrics (Coming Soon)
                </button>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                        disabled>
                    <i class="fas fa-terminal mr-2"></i>
                    Database Console (Coming Soon)
                </button>

                <a href="/db-servers/<?= $dbServer->id ?>/delete"
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
                   onclick="return confirm('Are you sure you want to delete this database server? This action cannot be undone.')">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Server
                </a>
            </div>
        </div>
    </div>
</div>