<?php

$active = 'db_servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Database Server Management</h1>
            <p class="text-gray-600 mt-1">Manage your database servers and monitor their status</p>
        </div>
        <div class="flex space-x-3">
            <!--<a href="/db-servers/dashboard" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-chart-line mr-2"></i>
                Dashboard
            </a>-->
            <a href="/db-servers/create"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Database Server
            </a>
        </div>
    </div>

    <!-- Database Server Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-database text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total DB Servers</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count($dbServers) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Online</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter($dbServers, fn($db) => $db->status === 'online')
                        ) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Offline</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter($dbServers, fn($db) => $db->status === 'offline')
                        ) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Needs Attention</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter(
                                $dbServers,
                                fn($db) => in_array($db->status, ['error', 'maintenance']) || in_array(
                                        $db->integrity_status,
                                        ['error', 'warning']
                                    )
                            )
                        ) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Servers Table -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">All Database Servers</h3>
        </div>

        <?php
        if (empty($dbServers)): ?>
            <div class="px-6 py-12 text-center">
                <i class="fas fa-database text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No database servers found</h3>
                <p class="text-gray-600 mb-6">Get started by adding your first database server</p>
                <a href="/db-servers/create"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add Database Server
                </a>
            </div>
        <?php
        else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Database Server
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Physical Server
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Type
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Integrity
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Environment
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last
                            Ping
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    foreach ($dbServers as $dbServer): ?>
                        <?php
                        $physicalServer = null;
                        if ($dbServer->physical_server_id) {
                            foreach ($physicalServers as $ps) {
                                if ($ps->id == $dbServer->physical_server_id) {
                                    $physicalServer = $ps;
                                    break;
                                }
                            }
                        }
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                            <i class="fas fa-database text-purple-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="/db-servers/<?= $dbServer->id ?>" class="hover:text-blue-600">
                                                <?= ($dbServer->name) ?>
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-500 font-mono"><?= ($dbServer->host) ?>
                                            :<?= $dbServer->port ?></div>
                                        <?php
                                        if ($dbServer->database_name): ?>
                                            <div class="text-xs text-gray-400"><?= ($dbServer->database_name) ?></div>
                                        <?php
                                        endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                if ($physicalServer): ?>
                                    <div class="text-sm text-gray-900">
                                        <a href="/servers/<?= $physicalServer->id ?>" class="hover:text-blue-600">
                                            <?= ($physicalServer->name) ?>
                                        </a>
                                    </div>
                                    <div class="text-sm text-gray-500"><?= ($physicalServer->host) ?></div>
                                <?php
                                else: ?>
                                    <span class="text-sm text-gray-400">Not assigned</span>
                                <?php
                                endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $typeColors = [
                                    'mysql' => 'bg-orange-100 text-orange-800',
                                    'postgresql' => 'bg-blue-100 text-blue-800',
                                    'mongodb' => 'bg-green-100 text-green-800',
                                    'redis' => 'bg-red-100 text-red-800',
                                    'sqlite' => 'bg-gray-100 text-gray-800',
                                    'mariadb' => 'bg-orange-100 text-orange-800',
                                    'oracle' => 'bg-purple-100 text-purple-800',
                                    'mssql' => 'bg-indigo-100 text-indigo-800'
                                ];
                                $typeColor = $typeColors[$dbServer->db_type] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $typeColor ?>">
                                        <?= strtoupper($dbServer->db_type) ?>
                                    </span>
                                <?php
                                if ($dbServer->version): ?>
                                    <div class="text-xs text-gray-500 mt-1"><?= ($dbServer->version) ?></div>
                                <?php
                                endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'online' => 'bg-green-100 text-green-800',
                                    'offline' => 'bg-red-100 text-red-800',
                                    'maintenance' => 'bg-yellow-100 text-yellow-800',
                                    'error' => 'bg-red-100 text-red-800'
                                ];
                                $statusColor = $statusColors[$dbServer->status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusColor ?>">
                                        <?php
                                        if ($dbServer->status === 'online'): ?>
                                            <i class="fas fa-circle text-green-400 mr-1.5"></i>
                                        <?php
                                        elseif ($dbServer->status === 'offline'): ?>
                                            <i class="fas fa-circle text-red-400 mr-1.5"></i>
                                        <?php
                                        elseif ($dbServer->status === 'maintenance'): ?>
                                            <i class="fas fa-tools text-yellow-400 mr-1.5"></i>
                                        <?php
                                        else: ?>
                                            <i class="fas fa-times-circle text-red-400 mr-1.5"></i>
                                        <?php
                                        endif; ?>
                                    <?= ucfirst($dbServer->status) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $integrityColors = [
                                    'ok' => 'bg-green-100 text-green-800',
                                    'warning' => 'bg-yellow-100 text-yellow-800',
                                    'error' => 'bg-red-100 text-red-800',
                                    'unknown' => 'bg-gray-100 text-gray-800'
                                ];
                                $integrityColor = $integrityColors[$dbServer->integrity_status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $integrityColor ?>">
                                        <?php
                                        if ($dbServer->integrity_status === 'ok'): ?>
                                            <i class="fas fa-shield-alt text-green-400 mr-1.5"></i>
                                        <?php
                                        elseif ($dbServer->integrity_status === 'warning'): ?>
                                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-1.5"></i>
                                        <?php
                                        elseif ($dbServer->integrity_status === 'error'): ?>
                                            <i class="fas fa-shield-alt text-red-400 mr-1.5"></i>
                                        <?php
                                        else: ?>
                                            <i class="fas fa-question-circle text-gray-400 mr-1.5"></i>
                                        <?php
                                        endif; ?>
                                    <?= ucfirst($dbServer->integrity_status) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <?= ucfirst($dbServer->environment) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php
                                if ($dbServer->last_ping): ?>
                                    <?= date('M j, Y g:i A', strtotime($dbServer->last_ping)) ?>
                                <?php
                                else: ?>
                                    Never
                                <?php
                                endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="/db-servers/<?= $dbServer->id ?>/test-connection"
                                       class="text-blue-600 hover:text-blue-900" title="Test Connection">
                                        <i class="fas fa-plug"></i>
                                    </a>
                                    <a href="/db-servers/<?= $dbServer->id ?>/integrity-check"
                                       class="text-purple-600 hover:text-purple-900" title="Check Integrity">
                                        <i class="fas fa-shield-alt"></i>
                                    </a>
                                    <?php
                                    if ($dbServer->backup_enabled): ?>
                                        <a href="/db-servers/<?= $dbServer->id ?>/backup"
                                           class="text-green-600 hover:text-green-900" title="Backup Database">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    <?php
                                    endif; ?>
                                    <a href="/db-servers/<?= $dbServer->id ?>"
                                       class="text-indigo-600 hover:text-indigo-900" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/db-servers/<?= $dbServer->id ?>/edit"
                                       class="text-yellow-600 hover:text-yellow-900" title="Edit Database Server">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/db-servers/<?= $dbServer->id ?>/delete"
                                       class="text-red-600 hover:text-red-900" title="Delete Database Server"
                                       onclick="return confirm('Are you sure you want to delete this database server?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php
        endif; ?>
    </div>
</div>