<?php

$active = 'systems';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= ($system->name) ?></h1>
            <p class="text-gray-600 mt-1">System details and management options</p>
        </div>
        <div class="flex space-x-3">
            <a href="/systems/<?= $system->id ?>/integrity-check"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-shield-alt mr-2"></i>
                Check Integrity
            </a>
            <?php
            if ($system->health_check_url): ?>
                <a href="/systems/<?= $system->id ?>/health-check"
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                    <i class="fas fa-heartbeat mr-2"></i>
                    Health Check
                </a>
            <?php
            endif; ?>
            <a href="/systems/<?= $system->id ?>/edit"
               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit System
            </a>
            <a href="/systems"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Systems
            </a>
        </div>
    </div>

    <!-- System Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <?php
                    $statusColors = [
                        'active' => 'bg-green-100 text-green-800',
                        'inactive' => 'bg-gray-100 text-gray-800',
                        'maintenance' => 'bg-yellow-100 text-yellow-800',
                        'error' => 'bg-red-100 text-red-800'
                    ];
                    $statusColor = $statusColors[$system->status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $statusColor ?>">
                        <?php
                        if ($system->status === 'active'): ?>
                            <i class="fas fa-circle text-green-400 mr-2"></i>
                        <?php
                        elseif ($system->status === 'error'): ?>
                            <i class="fas fa-times-circle text-red-400 mr-2"></i>
                        <?php
                        elseif ($system->status === 'maintenance'): ?>
                            <i class="fas fa-tools text-yellow-400 mr-2"></i>
                        <?php
                        else: ?>
                            <i class="fas fa-pause-circle text-gray-400 mr-2"></i>
                        <?php
                        endif; ?>
                        <?= ucfirst($system->status) ?>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">System Status</h3>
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
                        'changed' => 'bg-yellow-100 text-yellow-800',
                        'error' => 'bg-red-100 text-red-800',
                        'unknown' => 'bg-gray-100 text-gray-800'
                    ];
                    $integrityColor = $integrityColors[$system->integrity_status] ?? 'bg-gray-100 text-gray-800';
                    ?>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $integrityColor ?>">
                        <?php
                        if ($system->integrity_status === 'ok'): ?>
                            <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                        <?php
                        elseif ($system->integrity_status === 'changed'): ?>
                            <i class="fas fa-exclamation-triangle text-yellow-400 mr-2"></i>
                        <?php
                        elseif ($system->integrity_status === 'error'): ?>
                            <i class="fas fa-shield-alt text-red-400 mr-2"></i>
                        <?php
                        else: ?>
                            <i class="fas fa-question-circle text-gray-400 mr-2"></i>
                        <?php
                        endif; ?>
                        <?= ucfirst($system->integrity_status) ?>
                    </span>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-medium text-gray-900">Integrity</h3>
                    <p class="text-sm text-gray-500">
                        <?php
                        if ($system->last_integrity_check): ?>
                            <?= \AppOld\Helpers\TimeHelper::timeAgo($system->last_integrity_check) ?>
                        <?php
                        else: ?>
                            Never checked
                        <?php
                        endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Environment -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-layer-group text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Environment</p>
                    <p class="text-lg font-bold text-gray-900"><?= ucfirst($system->environment) ?></p>
                </div>
            </div>
        </div>

        <!-- Type -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-cube text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">System Type</p>
                    <p class="text-lg font-bold text-gray-900"><?= ucfirst($system->type) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Status Update -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                <p class="text-sm text-gray-500">Update system status or perform checks</p>
            </div>

            <!-- Quick Status Update Form -->
            <form method="POST" action="/systems/<?= $system->id ?>/status" class="flex items-center space-x-2">
                <?= \AppOld\Helpers\CSRF::getTokenField() ?>
                <select name="status"
                        class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <?php
                    foreach (\AppOld\Models\System::getStatusOptions() as $value => $label): ?>
                        <option value="<?= $value ?>" <?= $system->status === $value ? 'selected' : '' ?>>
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

    <!-- System Information Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Basic Information -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">System Name</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= ($system->name) ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Server</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <?php
                            if ($server): ?>
                                <a href="/servers/<?= $server->id ?>" class="text-blue-600 hover:text-blue-900">
                                    <?= ($server->name) ?>
                                </a>
                                <div class="text-xs text-gray-500"><?= ($server->host) ?></div>
                            <?php
                            else: ?>
                                <span class="text-red-500">Server not found</span>
                            <?php
                            endif; ?>
                        </dd>
                    </div>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Directory Path</dt>
                    <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-2 rounded"><?= ($system->directory_path) ?></dd>
                </div>

                <?php
                if ($system->url): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Access URL</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="<?= ($system->url) ?>" target="_blank" class="text-blue-600 hover:text-blue-900">
                                <?= ($system->url) ?>
                                <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </dd>
                    </div>
                <?php
                endif; ?>

                <?php
                if ($system->description): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= ($system->description) ?></dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>

        <!-- Technical Specifications -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Technical Details</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    if ($system->version): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Version</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= ($system->version) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($system->framework): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Framework</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= ($system->framework) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($system->language): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Language</dt>
                            <dd class="mt-1 text-sm text-gray-900"><?= ($system->language) ?></dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    if ($system->port): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Port</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono"><?= ($system->port) ?></dd>
                        </div>
                    <?php
                    endif; ?>
                </div>

                <?php
                if ($system->startup_command): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Startup Command</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono bg-gray-50 p-2 rounded"><?= ($system->startup_command) ?></dd>
                    </div>
                <?php
                endif; ?>

                <?php
                if ($system->health_check_url): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Health Check URL</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="<?= ($system->health_check_url) ?>" target="_blank"
                               class="text-blue-600 hover:text-blue-900">
                                <?= ($system->health_check_url) ?>
                                <i class="fas fa-external-link-alt ml-1"></i>
                            </a>
                        </dd>
                    </div>
                <?php
                endif; ?>
            </div>
        </div>
    </div>

    <!-- Integrity Configuration and Source/Target -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Integrity Configuration -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Integrity Configuration</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Integrity Checking</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $system->enable_integrity_check ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' ?>">
                            <?= $system->enable_integrity_check ? 'Enabled' : 'Disabled' ?>
                        </span>
                    </dd>
                </div>

                <?php
                if ($system->enable_integrity_check): ?>
                    <?php
                    $watchDirs = $system->getWatchDirectoriesArray(); ?>
                    <?php
                    if (!empty($watchDirs)): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Watch Directories</dt>
                            <dd class="mt-1">
                                <div class="flex flex-wrap gap-1">
                                    <?php
                                    foreach ($watchDirs as $dir): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800 font-mono">
                                        <?= (trim($dir)) ?>
                                    </span>
                                    <?php
                                    endforeach; ?>
                                </div>
                            </dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    $excludePatterns = $system->getExcludePatternsArray(); ?>
                    <?php
                    if (!empty($excludePatterns)): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Exclude Patterns</dt>
                            <dd class="mt-1">
                                <div class="flex flex-wrap gap-1">
                                    <?php
                                    foreach ($excludePatterns as $pattern): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800 font-mono">
                                        <?= (trim($pattern)) ?>
                                    </span>
                                    <?php
                                    endforeach; ?>
                                </div>
                            </dd>
                        </div>
                    <?php
                    endif; ?>

                    <?php
                    $configFiles = $system->getConfigFilesArray(); ?>
                    <?php
                    if (!empty($configFiles)): ?>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Config Files</dt>
                            <dd class="mt-1">
                                <div class="flex flex-wrap gap-1">
                                    <?php
                                    foreach ($configFiles as $file): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800 font-mono">
                                        <?= (trim($file)) ?>
                                    </span>
                                    <?php
                                    endforeach; ?>
                                </div>
                            </dd>
                        </div>
                    <?php
                    endif; ?>
                <?php
                endif; ?>
            </div>
        </div>

        <!-- Source/Target and Tags -->
        <div class="bg-white shadow-sm rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Configuration & Tags</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Source/Target Configuration</dt>
                    <dd class="mt-1">
                        <div class="flex space-x-2">
                            <?php
                            if ($system->is_source): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-upload mr-1"></i>
                                    Source
                                </span>
                            <?php
                            endif; ?>
                            <?php
                            if ($system->is_target): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-download mr-1"></i>
                                    Target
                                </span>
                            <?php
                            endif; ?>
                            <?php
                            if (!$system->is_source && !$system->is_target): ?>
                                <span class="text-sm text-gray-500">Not configured</span>
                            <?php
                            endif; ?>
                        </div>
                    </dd>
                </div>

                <?php
                $tags = $system->getTagsArray(); ?>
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
                                        <?= (trim($tag)) ?>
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

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?= date('M j, Y g:i A', strtotime($system->created_at)) ?>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-sm text-gray-900">
                        <?= date('M j, Y g:i A', strtotime($system->updated_at)) ?>
                    </dd>
                </div>

                <?php
                if ($system->notes): ?>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900"><?= ($system->notes) ?></dd>
                    </div>
                <?php
                endif; ?>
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
                <a href="/systems/<?= $system->id ?>/integrity-check"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-shield-alt mr-2"></i>
                    Check Integrity
                </a>

                <?php
                if ($system->health_check_url): ?>
                    <a href="/systems/<?= $system->id ?>/health-check"
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        <i class="fas fa-heartbeat mr-2"></i>
                        Health Check
                    </a>
                <?php
                endif; ?>

                <a href="/systems/<?= $system->id ?>/edit"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit System
                </a>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors"
                        disabled>
                    <i class="fas fa-code-branch mr-2"></i>
                    Compare Files (Coming Soon)
                </button>

                <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                        disabled>
                    <i class="fas fa-chart-line mr-2"></i>
                    View Logs (Coming Soon)
                </button>

                <a href="/systems/<?= $system->id ?>/delete"
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors"
                   onclick="return confirm('Are you sure you want to delete this system? This action cannot be undone.')">
                    <i class="fas fa-trash mr-2"></i>
                    Delete System
                </a>
            </div>
        </div>
    </div>
</div>