<?php

$active = 'systems';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">System Management</h1>
            <p class="text-gray-600 mt-1">Manage applications and services running on your servers</p>
        </div>
        <div class="flex space-x-3">
            <a href="/systems/create"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Add System
            </a>
        </div>
    </div>

    <!-- System Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-cube text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Systems</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count($systems) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter($systems, fn($s) => $s->status === 'active')
                        ) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Error</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter($systems, fn($s) => $s->status === 'error')
                        ) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-shield-alt text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Integrity Issues</p>
                    <p class="text-2xl font-bold text-gray-900"><?= count(
                            array_filter($systems, fn($s) => in_array($s->integrity_status, ['changed', 'error']))
                        ) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Systems Table -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">All Systems</h3>
        </div>

        <?php
        if (empty($systems)): ?>
            <div class="px-6 py-12 text-center">
                <i class="fas fa-cube text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No systems found</h3>
                <p class="text-gray-600 mb-6">Get started by adding your first system</p>
                <a href="/systems/create"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add System
                </a>
            </div>
        <?php
        else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            System
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Server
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    foreach ($systems as $system): ?>
                        <?php
                        $server = null;
                        foreach ($servers as $s) {
                            if ($s->id == $system->server_id) {
                                $server = $s;
                                break;
                            }
                        }
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <i class="fas fa-cube text-blue-600"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="/systems/<?= $system->id ?>" class="hover:text-blue-600">
                                                <?= ($system->name) ?>
                                            </a>
                                        </div>
                                        <div class="text-sm text-gray-500 font-mono"><?= ($system->directory_path) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                if ($server): ?>
                                    <div class="text-sm text-gray-900">
                                        <a href="/servers/<?= $server->id ?>" class="hover:text-blue-600">
                                            <?= ($server->name) ?>
                                        </a>
                                    </div>
                                    <div class="text-sm text-gray-500"><?= ($server->host) ?></div>
                                <?php
                                else: ?>
                                    <span class="text-sm text-red-500">Server not found</span>
                                <?php
                                endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?= ucfirst($system->type) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'active' => 'bg-green-100 text-green-800',
                                    'inactive' => 'bg-gray-100 text-gray-800',
                                    'maintenance' => 'bg-yellow-100 text-yellow-800',
                                    'error' => 'bg-red-100 text-red-800'
                                ];
                                $statusColor = $statusColors[$system->status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusColor ?>">
                                        <?php
                                        if ($system->status === 'active'): ?>
                                            <i class="fas fa-circle text-green-400 mr-1.5"></i>
                                        <?php
                                        elseif ($system->status === 'error'): ?>
                                            <i class="fas fa-times-circle text-red-400 mr-1.5"></i>
                                        <?php
                                        elseif ($system->status === 'maintenance'): ?>
                                            <i class="fas fa-tools text-yellow-400 mr-1.5"></i>
                                        <?php
                                        else: ?>
                                            <i class="fas fa-pause-circle text-gray-400 mr-1.5"></i>
                                        <?php
                                        endif; ?>
                                    <?= ucfirst($system->status) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $integrityColors = [
                                    'ok' => 'bg-green-100 text-green-800',
                                    'changed' => 'bg-yellow-100 text-yellow-800',
                                    'error' => 'bg-red-100 text-red-800',
                                    'unknown' => 'bg-gray-100 text-gray-800'
                                ];
                                $integrityColor = $integrityColors[$system->integrity_status] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $integrityColor ?>">
                                        <?php
                                        if ($system->integrity_status === 'ok'): ?>
                                            <i class="fas fa-shield-alt text-green-400 mr-1.5"></i>
                                        <?php
                                        elseif ($system->integrity_status === 'changed'): ?>
                                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-1.5"></i>
                                        <?php
                                        elseif ($system->integrity_status === 'error'): ?>
                                            <i class="fas fa-shield-alt text-red-400 mr-1.5"></i>
                                        <?php
                                        else: ?>
                                            <i class="fas fa-question-circle text-gray-400 mr-1.5"></i>
                                        <?php
                                        endif; ?>
                                    <?= ucfirst($system->integrity_status) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <?= ucfirst($system->environment) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="/systems/<?= $system->id ?>/integrity-check"
                                       class="text-blue-600 hover:text-blue-900" title="Check Integrity">
                                        <i class="fas fa-shield-alt"></i>
                                    </a>
                                    <?php
                                    if ($system->health_check_url): ?>
                                        <a href="/systems/<?= $system->id ?>/health-check"
                                           class="text-green-600 hover:text-green-900" title="Health Check">
                                            <i class="fas fa-heartbeat"></i>
                                        </a>
                                    <?php
                                    endif; ?>
                                    <a href="/systems/<?= $system->id ?>" class="text-indigo-600 hover:text-indigo-900"
                                       title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/systems/<?= $system->id ?>/edit"
                                       class="text-yellow-600 hover:text-yellow-900" title="Edit System">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="/systems/<?= $system->id ?>/delete" class="text-red-600 hover:text-red-900"
                                       title="Delete System"
                                       onclick="return confirm('Are you sure you want to delete this system?')">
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