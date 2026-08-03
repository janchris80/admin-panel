<?php

$active = 'servers';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Server</h1>
            <p class="text-gray-600 mt-1">Update server configuration and settings</p>
        </div>
        <div class="flex space-x-3">
            <a href="/servers/<?= $server->id ?>"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                View Details
            </a>
            <a href="/servers"
               class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Servers
            </a>
        </div>
    </div>

    <!-- Edit Server Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Server Information</h3>
        </div>

        <form method="POST" action="/servers/<?= $server->id ?>" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>

            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Server Name *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= ($server->name) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Production Web Server">
                </div>

                <div>
                    <label for="host" class="block text-sm font-medium text-gray-700 mb-2">Host/IP Address *</label>
                    <input type="text" id="host" name="host" required
                           value="<?= ($server->host) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="192.168.1.100 or server.example.com">
                </div>
            </div>

            <!-- Server Classification -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="server_type" class="block text-sm font-medium text-gray-700 mb-2">Server Type</label>
                    <select id="server_type" name="server_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                        <?php
                        foreach ($serverTypes as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $server->server_type === $value ? 'selected' : '' ?>>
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
                            <option value="<?= $value ?>" <?= $server->status === $value ? 'selected' : '' ?>>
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
                            <option value="<?= $value ?>" <?= $server->environment === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php
                        endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Server Specifications -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="os_type" class="block text-sm font-medium text-gray-700 mb-2">Operating System</label>
                    <input type="text" id="os_type" name="os_type"
                           value="<?= ($server->os_type ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Ubuntu, CentOS, Windows Server">
                </div>

                <div>
                    <label for="os_version" class="block text-sm font-medium text-gray-700 mb-2">OS Version</label>
                    <input type="text" id="os_version" name="os_version"
                           value="<?= ($server->os_version ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 20.04 LTS, 2019">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="cpu_cores" class="block text-sm font-medium text-gray-700 mb-2">CPU Cores</label>
                    <input type="number" id="cpu_cores" name="cpu_cores" min="1"
                           value="<?= $server->cpu_cores ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 4">
                </div>

                <div>
                    <label for="ram_gb" class="block text-sm font-medium text-gray-700 mb-2">RAM (GB)</label>
                    <input type="number" id="ram_gb" name="ram_gb" min="1"
                           value="<?= $server->ram_gb ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 8">
                </div>

                <div>
                    <label for="disk_gb" class="block text-sm font-medium text-gray-700 mb-2">Disk Space (GB)</label>
                    <input type="number" id="disk_gb" name="disk_gb" min="1"
                           value="<?= $server->disk_gb ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., 100">
                </div>
            </div>

            <!-- Connection Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username *</label>
                    <input type="text" id="username" name="username" required
                           value="<?= ($server->username) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., root, admin">
                </div>

                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700 mb-2">SSH Port</label>
                    <input type="number" id="port" name="port" min="1" max="65535"
                           value="<?= $server->port ?? 22 ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="22">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="Leave empty to keep current password">
                    <p class="mt-1 text-sm text-gray-500">Leave empty if no change needed</p>
                </div>

                <div>
                    <label for="private_key" class="block text-sm font-medium text-gray-700 mb-2">Private Key</label>
                    <textarea id="private_key" name="private_key" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                              placeholder="Paste your private key here (optional)"><?= ($server->private_key ?? '') ?></textarea>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                              placeholder="What is this server used for?"><?= ($server->description ?? '') ?></textarea>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <input type="text" id="location" name="location"
                           value="<?= ($server->location ?? '') ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Data Center A, Cloud Region">
                </div>
            </div>

            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
                <?php
                $tagsArray = $server->getTagsArray();
                $tagsString = implode(', ', $tagsArray);
                ?>
                <input type="text" id="tags" name="tags"
                       value="<?= ($tagsString) ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                       placeholder="web, database, backup (comma-separated)">
                <p class="mt-1 text-sm text-gray-500">Add tags to categorize and filter your servers</p>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/servers"
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Update Server
                </button>
            </div>
        </form>
    </div>
</div>