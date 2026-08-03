<?php
$active = 'migration_logs';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Migration Panel</h1>
            <p class="text-gray-600 mt-1">Manage file and database deployments</p>
        </div>
        <div class="flex space-x-3">
            <button type="button" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export Logs
            </button>
            <button type="button" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors" onclick="return confirm('Are you sure you want to clear all logs?')">
                <i class="fas fa-trash mr-2"></i>
                Clear Logs
            </button>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8">
            <a href="/migration-panel/files" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-file-code mr-2"></i>Files
            </a>
            <a href="/migration-panel/database" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-database mr-2"></i>Database
            </a>
            <a href="/migration-panel/settings" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-cog mr-2"></i>Settings
            </a>
            <a href="/migration-panel/logs" class="border-blue-500 text-blue-600 whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-list mr-2"></i>Logs
            </a>
        </nav>
    </div>

    <!-- Log Filters -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center space-x-2">
                <label for="log_type" class="text-sm font-medium text-gray-700">Type:</label>
                <select id="log_type" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    <option value="file_upload">File Upload</option>
                    <option value="file_deploy">File Deploy</option>
                    <option value="file_integrity">File Integrity</option>
                    <option value="db_migration">DB Migration</option>
                    <option value="db_integrity">DB Integrity</option>
                    <option value="rollback">Rollback</option>
                    <option value="backup">Backup</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <label for="log_status" class="text-sm font-medium text-gray-700">Status:</label>
                <select id="log_status" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Status</option>
                    <option value="success">Success</option>
                    <option value="warning">Warning</option>
                    <option value="error">Error</option>
                    <option value="info">Info</option>
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <label for="date_from" class="text-sm font-medium text-gray-700">From:</label>
                <input type="date" id="date_from" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex items-center space-x-2">
                <label for="date_to" class="text-sm font-medium text-gray-700">To:</label>
                <input type="date" id="date_to" class="px-3 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <button type="button" class="px-4 py-1 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-filter mr-1"></i>
                Filter
            </button>

            <button type="button" class="px-4 py-1 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                <i class="fas fa-redo mr-1"></i>
                Reset
            </button>
        </div>
    </div>

    <!-- Real-time Log Stream -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900">
                <i class="fas fa-stream text-green-600 mr-2"></i>
                Live Log Stream
            </h3>
            <div class="flex items-center space-x-2">
                <span class="flex items-center text-sm text-gray-600">
                    <span class="flex h-2 w-2 mr-2">
                        <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    Live
                </span>
                <button type="button" id="toggle-stream" class="px-3 py-1 bg-green-600 text-white text-sm rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <i class="fas fa-pause mr-1"></i>
                    Pause
                </button>
            </div>
        </div>
        <div class="p-4">
            <div id="live-log-stream" class="bg-gray-900 text-green-400 p-4 rounded-md font-mono text-sm h-64 overflow-y-auto">
                <div class="log-entry">[<?= date('Y-m-d H:i:s') ?>] INFO: Migration panel loaded successfully</div>
                <div class="log-entry">[<?= date('Y-m-d H:i:s', strtotime('-1 minute')) ?>] SUCCESS: File integrity check completed for Production → Staging</div>
                <div class="log-entry">[<?= date('Y-m-d H:i:s', strtotime('-2 minutes')) ?>] INFO: Starting file upload process...</div>
                <div class="log-entry cursor">_</div>
            </div>
        </div>
    </div>

    <!-- Migration History Logs -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">
                <i class="fas fa-history text-blue-600 mr-2"></i>
                Migration History
            </h3>
        </div>

        <?php if (empty($logs)): ?>
            <div class="px-6 py-12 text-center">
                <i class="fas fa-file-alt text-gray-400 text-4xl mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No logs found</h3>
                <p class="text-gray-600">Migration logs will appear here once operations are performed</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= date('M j, Y g:i A', strtotime($log['created_at'])) ?>
                                <div class="text-xs text-gray-500"><?= \AppOld\Helpers\TimeHelper::timeAgo($log['created_at']) ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $typeColors = [
                                    'file_upload' => 'bg-blue-100 text-blue-800',
                                    'file_deploy' => 'bg-green-100 text-green-800',
                                    'file_integrity' => 'bg-purple-100 text-purple-800',
                                    'db_migration' => 'bg-indigo-100 text-indigo-800',
                                    'db_integrity' => 'bg-pink-100 text-pink-800',
                                    'rollback' => 'bg-red-100 text-red-800',
                                    'backup' => 'bg-yellow-100 text-yellow-800'
                                ];
                                $typeColor = $typeColors[$log['type']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $typeColor ?>">
                                        <?php if ($log['type'] === 'file_upload'): ?>
                                            <i class="fas fa-upload mr-1"></i>
                                        <?php elseif ($log['type'] === 'file_deploy'): ?>
                                            <i class="fas fa-rocket mr-1"></i>
                                        <?php elseif ($log['type'] === 'file_integrity'): ?>
                                            <i class="fas fa-shield-alt mr-1"></i>
                                        <?php elseif ($log['type'] === 'db_migration'): ?>
                                            <i class="fas fa-database mr-1"></i>
                                        <?php elseif ($log['type'] === 'db_integrity'): ?>
                                            <i class="fas fa-check-double mr-1"></i>
                                        <?php elseif ($log['type'] === 'rollback'): ?>
                                            <i class="fas fa-undo mr-1"></i>
                                        <?php else: ?>
                                            <i class="fas fa-save mr-1"></i>
                                        <?php endif; ?>
                                    <?= ucfirst(str_replace('_', ' ', $log['type'])) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'success' => 'bg-green-100 text-green-800',
                                    'warning' => 'bg-yellow-100 text-yellow-800',
                                    'error' => 'bg-red-100 text-red-800',
                                    'info' => 'bg-blue-100 text-blue-800'
                                ];
                                $statusColor = $statusColors[$log['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusColor ?>">
                                        <?php if ($log['status'] === 'success'): ?>
                                            <i class="fas fa-check mr-1"></i>
                                        <?php elseif ($log['status'] === 'warning'): ?>
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                        <?php elseif ($log['status'] === 'error'): ?>
                                            <i class="fas fa-times mr-1"></i>
                                        <?php else: ?>
                                            <i class="fas fa-info mr-1"></i>
                                        <?php endif; ?>
                                    <?= ucfirst($log['status']) ?>
                                    </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="max-w-xs truncate" title="<?= htmlspecialchars($log['message']) ?>">
                                    <?= htmlspecialchars($log['message']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-user text-gray-600 text-xs"></i>
                                    </div>
                                    <div class="ml-2">
                                        <div class="text-sm font-medium text-gray-900">admin</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button type="button" class="text-blue-600 hover:text-blue-900" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="text-green-600 hover:text-green-900" title="Repeat Action">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                    <?php if ($log['status'] === 'success' && in_array($log['type'], ['file_deploy', 'db_migration'])): ?>
                                        <button type="button" class="text-red-600 hover:text-red-900" title="Rollback">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="bg-gray-50 px-6 py-3 flex items-center justify-between border-t border-gray-200">
                <div class="flex-1 flex justify-between sm:hidden">
                    <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</a>
                    <a href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</a>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span class="font-medium"><?= count($logs) ?></span> of <span class="font-medium"><?= count($logs) ?></span> results
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-blue-50 text-sm font-medium text-blue-600">1</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Log Detail Modal (hidden by default) -->
<div id="log-detail-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Log Details</h3>
            <button type="button" onclick="closeLogModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="log-detail-content" class="space-y-4">
            <!-- Log details will be loaded here -->
        </div>
    </div>
</div>

<script>
    // Toggle live stream
    document.getElementById('toggle-stream').addEventListener('click', function() {
        const button = this;
        const icon = button.querySelector('i');
        const text = button.querySelector('span') || button;

        if (button.textContent.includes('Pause')) {
            icon.className = 'fas fa-play mr-1';
            button.innerHTML = '<i class="fas fa-play mr-1"></i>Resume';
            button.className = button.className.replace('bg-green-600 hover:bg-green-700', 'bg-blue-600 hover:bg-blue-700');
            // Stop live updates
        } else {
            icon.className = 'fas fa-pause mr-1';
            button.innerHTML = '<i class="fas fa-pause mr-1"></i>Pause';
            button.className = button.className.replace('bg-blue-600 hover:bg-blue-700', 'bg-green-600 hover:bg-green-700');
            // Resume live updates
        }
    });

    // Simulate live log updates
    let logCounter = 0;
    function addLogEntry(message, type = 'INFO') {
        const stream = document.getElementById('live-log-stream');
        const cursor = stream.querySelector('.cursor');
        const timestamp = new Date().toISOString().slice(0, 19).replace('T', ' ');

        const entry = document.createElement('div');
        entry.className = 'log-entry';
        entry.textContent = `[${timestamp}] ${type}: ${message}`;

        stream.insertBefore(entry, cursor);
        stream.scrollTop = stream.scrollHeight;

        // Keep only last 50 entries
        const entries = stream.querySelectorAll('.log-entry:not(.cursor)');
        if (entries.length > 50) {
            entries[0].remove();
        }
    }

    // Simulate some log activity
    setTimeout(() => addLogEntry('File upload initiated for config.php'), 2000);
    setTimeout(() => addLogEntry('File validation passed', 'SUCCESS'), 4000);
    setTimeout(() => addLogEntry('Deploying to staging server...', 'INFO'), 6000);

    function closeLogModal() {
        document.getElementById('log-detail-modal').classList.add('hidden');
    }
</script>