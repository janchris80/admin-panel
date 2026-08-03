<?php

$active = 'servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Server Dashboard</h1>
            <p class="text-gray-600 mt-1">Overview of all servers and their status</p>
        </div>
        <div class="flex space-x-3">
            <a href="/servers"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-list mr-2"></i>
                Server List
            </a>
            <a href="/servers/create"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add Server
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Servers -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-server text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Servers</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['total'] ?></p>
                </div>
            </div>
        </div>

        <!-- Online Servers -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Online</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['online'] ?></p>
                </div>
            </div>
        </div>

        <!-- Offline Servers -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Offline</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['offline'] ?></p>
                </div>
            </div>
        </div>

        <!-- Warning/Maintenance -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Needs Attention</p>
                    <p class="text-2xl font-bold text-gray-900"><?= $stats['warning'] + $stats['maintenance'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Server Types Distribution -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Servers by Type</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php
                    foreach ($stats['by_type'] as $type => $count): ?>
                        <?php
                        if ($count > 0): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700"><?= ucfirst($type) ?></span>
                                </div>
                                <span class="text-sm text-gray-900"><?= $count ?></span>
                            </div>
                        <?php
                        endif; ?>
                    <?php
                    endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Environment Distribution -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Servers by Environment</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <?php
                    $envColors = [
                        'production' => 'bg-red-500',
                        'staging' => 'bg-yellow-500',
                        'development' => 'bg-green-500',
                        'testing' => 'bg-purple-500'
                    ];
                    ?>
                    <?php
                    foreach ($stats['by_environment'] as $env => $count): ?>
                        <?php
                        if ($count > 0): ?>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 <?= $envColors[$env] ?? 'bg-gray-500' ?> rounded-full mr-3"></div>
                                    <span class="text-sm font-medium text-gray-700"><?= ucfirst($env) ?></span>
                                </div>
                                <span class="text-sm text-gray-900"><?= $count ?></span>
                            </div>
                        <?php
                        endif; ?>
                    <?php
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Servers Needing Attention -->
    <?php
    if (!empty($serversNeedingAttention)): ?>
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Servers Needing Attention</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Server
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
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
                    foreach ($serversNeedingAttention as $server): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                            <i class="fas fa-server text-gray-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="/servers/<?= $server->id ?>" class="hover:text-blue-600">
                                                <?= ($server->name) ?>
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-500"><?= ($server->host) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'maintenance' => 'bg-yellow-100 text-yellow-800',
                                    'warning' => 'bg-orange-100 text-orange-800'
                                ];
                                $statusColor = $statusColors[$server->status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusColor ?>">
                                    <?php
                                    if ($server->status === 'maintenance'): ?>
                                        <i class="fas fa-tools text-yellow-400 mr-1.5"></i>
                                    <?php
                                    else: ?>
                                        <i class="fas fa-exclamation-triangle text-orange-400 mr-1.5"></i>
                                    <?php
                                    endif; ?>
                                    <?= ucfirst($server->status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <?= ucfirst($server->environment) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php
                                if ($server->last_ping): ?>
                                    <?= \AppOld\Helpers\TimeHelper::timeAgo($server->last_ping) ?>
                                <?php
                                else: ?>
                                    Never
                                <?php
                                endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="/servers/<?= $server->id ?>/ping" class="text-blue-600 hover:text-blue-900"
                                       title="Ping Server">
                                        <i class="fas fa-wifi"></i>
                                    </a>
                                    <a href="/servers/<?= $server->id ?>" class="text-green-600 hover:text-green-900"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/servers/<?= $server->id ?>/edit"
                                       class="text-yellow-600 hover:text-yellow-900" title="Edit Server">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php
                    endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php
    endif; ?>

    <!-- Quick Actions -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <button type="button"
                        class="flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                        disabled>
                    <i class="fas fa-sync-alt mr-2"></i>
                    Ping All Servers
                </button>

                <button type="button"
                        class="flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                        disabled>
                    <i class="fas fa-download mr-2"></i>
                    Export Report
                </button>

                <button type="button"
                        class="flex items-center justify-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"
                        disabled>
                    <i class="fas fa-chart-line mr-2"></i>
                    View Analytics
                </button>

                <button type="button"
                        class="flex items-center justify-center px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors"
                        disabled>
                    <i class="fas fa-cog mr-2"></i>
                    Settings
                </button>
            </div>
            <p class="text-xs text-gray-500 mt-3">* Some features are coming soon</p>
        </div>
    </div>
</div>