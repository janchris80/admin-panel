<?php

$active = 'servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($server->name) ?></h1>
            <p class="text-gray-600 mt-1">Server details and management options</p>
        </div>
        <div class="flex space-x-3">
            <a href="/servers/<?= $server->id ?>/ping"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-wifi mr-2"></i>
                Ping Server
            </a>
            <a href="/servers/<?= $server->id ?>/edit"
               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit Server
            </a>
            <a href="/servers"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Servers
            </a>
        </div>
    </div>

    <!-- Server Status Card -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <?php
                    $statusColors = [
                        'online' => 'bg-green-100 text-green-800',
                        'offline' => 'bg-red-100 text-red-800',
                        'maintenance' => 'bg-yellow-100 text-yellow-800',
                        'warning' => 'bg-orange-100 text-orange-800'
                    ];
                    $statusColor = $statusColors[$server->status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $statusColor ?>">
                        <?php
                        if ($server->status === 'online'): ?>
                            <i class="fas fa-circle text-green-400 mr-2"></i>
                        <?php
                        elseif ($server->status === 'offline'): ?>
                            <i class="fas fa-circle text-red-400 mr-2"></i>
                        <?php
                        elseif ($server->status === 'maintenance'): ?>
                            <i class="fas fa-tools text-yellow-400 mr-2"></i>
                        <?php
                        else: ?>
                            <i class="fas fa-exclamation-triangle text-orange-400 mr-2"></i>
                        <?php
                        endif; ?>
                        <?= ucfirst($server->status) ?>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Server Status</h3>
                    <p class="text-sm text-gray-500">
                        Last ping:
                        <?php
                        if ($server->last_ping): ?>
                            <?= date('M j, Y g:i A', strtotime($server->last_ping)) ?>
                        <?php
                        else: ?>
                            Never
                        <?php
                        endif; ?>
                    </p>
                </div>
            </div>

            <!-- Quick Status Update Form -->
            <form method="POST" action="/servers/<?= $server->id ?>/status" class="flex items-center space-x-2">
                <?= \AppOld\Helpers\CSRF::getTokenField() ?>
                <select name="status"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php
                    foreach (\AppOld\Models\Server::getStatusOptions() as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $server->status === $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php
                    endforeach; ?>
                </select>
                <button type="submit"
                        class="px-3 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Update
                </button>
            </form>
        </div>
    </div>

    <!-- Server Information Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Basic Information -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Server Name</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($server->name) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Host/IP</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= htmlspecialchars($server->host) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Server Type</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <?= ucfirst($server->server_type) ?>
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Environment</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <?= ucfirst($server->environment) ?>
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">SSH Port</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= $server->port ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Username</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono"><?= htmlspecialchars($server->username) ?></dd>
                    </div>
                </div>

                <?php
                if ($server->location): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Location</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($server->location) ?></dd>
                    </div>
                <?php
                endif; ?>

                <?php
                if ($server->description): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($server->description) ?></dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>

        <!-- Server Specifications -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Specifications</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Operating System</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->os_type ? htmlspecialchars($server->os_type) : 'Not specified' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">OS Version</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->os_version ? htmlspecialchars($server->os_version) : 'Not specified' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">CPU Cores</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->cpu_cores ? $server->cpu_cores . ' cores' : 'Not specified' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">RAM</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->ram_gb ? $server->ram_gb . ' GB' : 'Not specified' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Disk Space</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->disk_gb ? $server->disk_gb . ' GB' : 'Not specified' ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Uptime</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?= $server->getFormattedUptime() ?>
                        </dd>
                    </div>
                </div>

                <?php
                if ($server->getSpecsSummary()): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Summary</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= htmlspecialchars($server->getSpecsSummary()) ?></dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>
    </div>

    <!-- Tags and Monitoring -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tags -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tags</h3>
            </div>
            <div class="p-6">
                <?php
                $tags = $server->getTagsArray(); ?>
                <?php
                if (!empty($tags)): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php
                        foreach ($tags as $tag): ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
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
            </div>
        </div>

        <!-- Monitoring Information -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Monitoring</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Ping</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?php
                        if ($server->last_ping): ?>
                            <?= date('M j, Y g:i A', strtotime($server->last_ping)) ?>
                            <span class="text-gray-500">(<?= \AppOld\Helpers\TimeHelper::timeAgo(
                                    $server->last_ping
                                ) ?>)</span>
                        <?php
                        else: ?>
                            Never
                        <?php
                        endif; ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Backup</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?php
                        if ($server->last_backup): ?>
                            <?= date('M j, Y g:i A', strtotime($server->last_backup)) ?>
                            <span class="text-gray-500">(<?= \AppOld\Helpers\TimeHelper::timeAgo(
                                    $server->last_backup
                                ) ?>)</span>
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
                        <?= date('M j, Y g:i A', strtotime($server->created_at)) ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?= date('M j, Y g:i A', strtotime($server->updated_at)) ?>
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Actions</h3>
        </div>
        <div class="p-6">
            <div class="flex flex-wrap gap-3">
                <a href="/servers/<?= $server->id ?>/ping"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-wifi mr-2"></i>
                    Ping Server
                </a>

                <a href="/servers/<?= $server->id ?>/edit"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Server
                </a>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors"
                        disabled>
                    <i class="fas fa-terminal mr-2"></i>
                    SSH Console (Coming Soon)
                </button>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors"
                        disabled>
                    <i class="fas fa-chart-line mr-2"></i>
                    Monitoring (Coming Soon)
                </button>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                        disabled>
                    <i class="fas fa-save mr-2"></i>
                    Backup (Coming Soon)
                </button>

                <a href="/servers/<?= $server->id ?>/delete"
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
                   onclick="return confirm('Are you sure you want to delete this server? This action cannot be undone.')">
                    <i class="fas fa-trash mr-2"></i>
                    Delete Server
                </a>
            </div>
        </div>
    </div>
</div>