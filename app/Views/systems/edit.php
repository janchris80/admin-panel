<?php

$active = 'systems';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit System</h1>
            <p class="text-gray-600 mt-1">Update system configuration and settings</p>
        </div>
        <div class="flex space-x-3">
            <a href="/systems/<?= $system->id ?>"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                View Details
            </a>
            <a href="/systems"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Systems
            </a>
        </div>
    </div>

    <!-- Edit System Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">System Information</h3>
        </div>

        <form method="POST" action="/systems/<?= $system->id ?>" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>

            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">System Name *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= ($system->name) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Master System">
                </div>

                <div>
                    <label for="server_id" class="block text-sm font-medium text-gray-700 mb-2">Server *</label>
                    <select id="server_id" name="server_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <option value="">Select a server</option>
                        <?php
                        foreach ($servers as $server): ?>
                            <option value="<?= $server->id ?>" <?= $system->server_id == $server->id ? 'selected' : '' ?>>
                                <?= ($server->name) ?> (<?= ($server->host) ?>)
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label for="directory_path" class="block text-sm font-medium text-gray-700 mb-2">Directory Path
                    *</label>
                <input type="text" id="directory_path" name="directory_path" required
                       value="<?= ($system->directory_path) ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                       placeholder="/var/www/vhosts/rvbtsystem.com/master.rvbtsystem.com/">
            </div>

            <!-- System Classification -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">System Type</label>
                    <select id="type" name="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <?php
                        foreach ($systemTypes as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $system->type === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="status" name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <?php
                        foreach ($statusOptions as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $system->status === $value ? 'selected' : '' ?>>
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
                            <option value="<?= $value ?>" <?= $system->environment === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Technical Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label for="version" class="block text-sm font-medium text-gray-700 mb-2">Version</label>
                    <input type="text" id="version" name="version"
                           value="<?= ($system->version ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 1.0.0">
                </div>

                <div>
                    <label for="framework" class="block text-sm font-medium text-gray-700 mb-2">Framework</label>
                    <input type="text" id="framework" name="framework"
                           value="<?= ($system->framework ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Laravel, WordPress">
                </div>

                <div>
                    <label for="language" class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                    <input type="text" id="language" name="language"
                           value="<?= ($system->language ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., PHP, Node.js">
                </div>

                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700 mb-2">Port</label>
                    <input type="text" id="port" name="port"
                           value="<?= ($system->port ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 8080">
                </div>
            </div>

            <!-- URLs and Commands -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="url" class="block text-sm font-medium text-gray-700 mb-2">Access URL</label>
                    <input type="url" id="url" name="url"
                           value="<?= ($system->url ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="https://master.rvbtsystem.com">
                </div>

                <div>
                    <label for="health_check_url" class="block text-sm font-medium text-gray-700 mb-2">Health Check
                        URL</label>
                    <input type="url" id="health_check_url" name="health_check_url"
                           value="<?= ($system->health_check_url ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="https://master.rvbtsystem.com/health">
                </div>
            </div>

            <div>
                <label for="startup_command" class="block text-sm font-medium text-gray-700 mb-2">Startup
                    Command</label>
                <input type="text" id="startup_command" name="startup_command"
                       value="<?= ($system->startup_command ?? '') ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                       placeholder="e.g., php artisan serve --host=0.0.0.0 --port=8000">
            </div>

            <!-- Integrity Check Configuration -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Integrity Check Configuration</h4>

                <div class="space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="enable_integrity_check" name="enable_integrity_check" value="1"
                            <?= $system->enable_integrity_check ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="enable_integrity_check" class="ml-2 block text-sm text-gray-900">
                            Enable integrity checking for this system
                        </label>
                    </div>

                    <div>
                        <label for="watch_directories" class="block text-sm font-medium text-gray-700 mb-2">Watch
                            Directories</label>
                        <?php
                        $watchDirsArray = $system->getWatchDirectoriesArray();
                        $watchDirsString = implode(', ', $watchDirsArray);
                        ?>
                        <input type="text" id="watch_directories" name="watch_directories"
                               value="<?= ($watchDirsString) ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder="app, config, public (comma-separated relative paths)">
                        <p class="mt-1 text-sm text-gray-500">Directories to monitor for changes (relative to system
                            path)</p>
                    </div>

                    <div>
                        <label for="exclude_patterns" class="block text-sm font-medium text-gray-700 mb-2">Exclude
                            Patterns</label>
                        <?php
                        $excludePatternsArray = $system->getExcludePatternsArray();
                        $excludePatternsString = implode(', ', $excludePatternsArray);
                        ?>
                        <input type="text" id="exclude_patterns" name="exclude_patterns"
                               value="<?= ($excludePatternsString) ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder="*.log, *.tmp, cache/* (comma-separated patterns)">
                        <p class="mt-1 text-sm text-gray-500">File patterns to exclude from integrity checking</p>
                    </div>

                    <div>
                        <label for="config_files" class="block text-sm font-medium text-gray-700 mb-2">Important Config
                            Files</label>
                        <?php
                        $configFilesArray = $system->getConfigFilesArray();
                        $configFilesString = implode(', ', $configFilesArray);
                        ?>
                        <input type="text" id="config_files" name="config_files"
                               value="<?= ($configFilesString) ?>"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors font-mono"
                               placeholder=".env, config/app.php, composer.json (comma-separated)">
                        <p class="mt-1 text-sm text-gray-500">Critical configuration files to monitor closely</p>
                    </div>
                </div>
            </div>

            <!-- Source/Target Configuration -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Source/Target Configuration</h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_source" name="is_source" value="1"
                            <?= $system->is_source ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_source" class="ml-2 block text-sm text-gray-900">
                            Can be used as source for comparisons
                        </label>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="is_target" name="is_target" value="1"
                            <?= $system->is_target ? 'checked' : '' ?>
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="is_target" class="ml-2 block text-sm text-gray-900">
                            Can be used as target for comparisons
                        </label>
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
                                  placeholder="What is this system used for?"><?= ($system->description ?? '') ?></textarea>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                  placeholder="Additional notes or comments"><?= ($system->notes ?? '') ?></textarea>
                    </div>
                </div>

                <div>
                    <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                    <?php
                    $tagsArray = $system->getTagsArray();
                    $tagsString = implode(', ', $tagsArray);
                    ?>
                    <input type="text" id="tags" name="tags"
                           value="<?= ($tagsString) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="web, api, critical (comma-separated)">
                    <p class="mt-1 text-sm text-gray-500">Add tags to categorize and filter your systems</p>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/systems"
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Update System
                </button>
            </div>
        </form>
    </div>
</div>