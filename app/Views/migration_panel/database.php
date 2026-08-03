<?php

$active = 'migration_database';
?>

<div class="space-y-6">
    <!-- Page Header with Breadcrumb -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Migration Panel</h1>
        <p class="text-gray-600 mt-1">Manage file and database deployments</p>
    </div>

    <!-- Tab Navigation -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8">
            <a href="/migration-panel/files"
               class="<?= $active === 'migration_files' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-file-code mr-2"></i>Files
            </a>
            <a href="/migration-panel/database"
               class="<?= $active === 'migration_database' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-database mr-2"></i>Database
            </a>
            <a href="/migration-panel/settings"
               class="<?= $active === 'migration_settings' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-cog mr-2"></i>Settings
            </a>
            <a href="/migration-panel/logs"
               class="<?= $active === 'migration_logs' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?> whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                <i class="fas fa-list mr-2"></i>Logs
            </a>
        </nav>
    </div>

    <!-- Database Server Selection -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Database Server Selection</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="source_db" class="block text-sm font-medium text-gray-700 mb-2">Source Database</label>
                <select id="source_db" name="source_db"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select source database</option>
                    <?php
                    foreach ($dbServers as $dbServer): ?>
                        <option value="<?= $dbServer->id ?>" data-type="<?= $dbServer->db_type ?>">
                            <?= ($dbServer->name) ?>
                            (<?= strtoupper($dbServer->db_type) ?> - <?= ($dbServer->host) ?>:<?= $dbServer->port ?>)
                        </option>
                    <?php
                    endforeach; ?>
                </select>
            </div>
            <div>
                <label for="target_db" class="block text-sm font-medium text-gray-700 mb-2">Target Database</label>
                <select id="target_db" name="target_db"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select target database</option>
                    <?php
                    foreach ($dbServers as $dbServer): ?>
                        <option value="<?= $dbServer->id ?>" data-type="<?= $dbServer->db_type ?>">
                            <?= ($dbServer->name) ?>
                            (<?= strtoupper($dbServer->db_type) ?> - <?= ($dbServer->host) ?>:<?= $dbServer->port ?>)
                        </option>
                    <?php
                    endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Connection Test -->
        <div class="mt-4 flex space-x-3">
            <button id="test-source"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                <i class="fas fa-plug mr-2"></i>Test Source Connection
            </button>
            <button id="test-target"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                <i class="fas fa-plug mr-2"></i>Test Target Connection
            </button>
        </div>
    </div>

    <!-- Manual SQL Operations -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Manual SQL Operations</h3>

        <!-- SQL Query Editor -->
        <div class="mb-4">
            <label for="sql_query" class="block text-sm font-medium text-gray-700 mb-2">SQL Query</label>
            <textarea id="sql_query" name="sql_query" rows="6"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                      placeholder="SELECT * FROM users WHERE active = 1;"></textarea>
        </div>

        <!-- Query Actions -->
        <div class="flex items-center justify-between">
            <div class="flex space-x-3">
                <button id="execute-source"
                        class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    <i class="fas fa-play mr-2"></i>Execute on Source
                </button>
                <button id="execute-target"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                    <i class="fas fa-play mr-2"></i>Execute on Target
                </button>
                <button id="execute-both"
                        class="px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700">
                    <i class="fas fa-sync mr-2"></i>Execute on Both
                </button>
            </div>
            <div class="flex space-x-2">
                <button id="save-query" class="px-3 py-2 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700">
                    <i class="fas fa-save mr-1"></i>Save Query
                </button>
                <button id="export-results"
                        class="px-3 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">
                    <i class="fas fa-download mr-1"></i>Export Results
                </button>
            </div>
        </div>

        <!-- Query Results -->
        <div id="query-results" class="mt-6 hidden">
            <h4 class="text-md font-medium text-gray-900 mb-3">Query Results</h4>
            <div class="overflow-x-auto">
                <table id="results-table" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <!-- Table headers will be populated by JavaScript -->
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Table data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Database Integrity Check -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Database Integrity Check</h3>
            <button id="run-db-integrity"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-shield-alt mr-2"></i>Check DB Integrity
            </button>
        </div>

        <!-- Integrity Check Status -->
        <div id="db-integrity-status" class="hidden mb-4">
            <div class="flex items-center space-x-2">
                <div id="db-integrity-spinner"
                     class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                <span id="db-integrity-text" class="text-sm text-gray-600">Running database integrity check...</span>
            </div>
        </div>

        <!-- Schema Comparison Results -->
        <div id="schema-comparison" class="hidden">
            <h4 class="text-md font-medium text-gray-900 mb-3">Schema Comparison</h4>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Table
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Source Rows
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Target Rows
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                    </thead>
                    <tbody id="schema-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Results will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Schema Diff Viewer -->
    <div id="schema-diff-viewer" class="bg-white shadow-sm rounded-lg p-6 hidden">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Schema Comparison</h3>
            <button id="close-schema-diff" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Table Info -->
        <div class="mb-4 p-3 bg-gray-50 rounded-md">
            <div class="flex items-center justify-between">
                <span id="schema-table-name" class="font-medium text-gray-900"></span>
                <div class="flex space-x-2">
                    <button id="auto-fix-schema"
                            class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                        <i class="fas fa-magic mr-1"></i>Auto-Fix
                    </button>
                    <button id="generate-migration"
                            class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700">
                        <i class="fas fa-code mr-1"></i>Generate Migration
                    </button>
                </div>
            </div>
        </div>

        <!-- Schema Diff Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Source Schema</h4>
                <div class="border rounded-md">
                    <pre id="source-schema"
                         class="p-4 text-sm bg-gray-50 overflow-auto max-h-96 whitespace-pre-wrap font-mono"></pre>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Target Schema</h4>
                <div class="border rounded-md">
                    <pre id="target-schema"
                         class="p-4 text-sm bg-gray-50 overflow-auto max-h-96 whitespace-pre-wrap font-mono"></pre>
                </div>
            </div>
        </div>

        <!-- Schema Actions -->
        <div class="mt-4 flex justify-center space-x-3">
            <button id="apply-to-target"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                <i class="fas fa-arrow-right mr-2"></i>Apply to Target
            </button>
            <button id="sync-schema"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                <i class="fas fa-sync mr-2"></i>Sync Schema
            </button>
            <button id="backup-before-sync"
                    class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700">
                <i class="fas fa-save mr-2"></i>Backup & Sync
            </button>
        </div>
    </div>

    <!-- Database Actions -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900">Database Operations</h3>
            <div class="flex space-x-3">
                <button id="backup-databases"
                        class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500">
                    <i class="fas fa-save mr-2"></i>Backup First
                </button>
                <button id="sync-all-tables"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <i class="fas fa-sync mr-2"></i>Sync All
                </button>
                <button id="generate-report"
                        class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <i class="fas fa-chart-bar mr-2"></i>Generate Report
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Database Operations -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sourceDb = document.getElementById('source_db');
        const targetDb = document.getElementById('target_db');
        const sqlQuery = document.getElementById('sql_query');

        // Connection testing
        document.getElementById('test-source').addEventListener('click', function () {
            if (!sourceDb.value) {
                alert('Please select a source database');
                return;
            }
            testConnection(sourceDb.value, 'source');
        });

        document.getElementById('test-target').addEventListener('click', function () {
            if (!targetDb.value) {
                alert('Please select a target database');
                return;
            }
            testConnection(targetDb.value, 'target');
        });

        function testConnection(dbId, type) {
            const button = document.getElementById(`test-${type}`);
            const originalText = button.innerHTML;

            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Testing...';
            button.disabled = true;

            // Simulate API call
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Connected';
                button.className = button.className.replace('bg-blue-600 hover:bg-blue-700', 'bg-green-600 hover:bg-green-700');

                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.className = button.className.replace('bg-green-600 hover:bg-green-700', 'bg-blue-600 hover:bg-blue-700');
                    button.disabled = false;
                }, 2000);
            }, 1500);
        }

        // SQL Query execution
        document.getElementById('execute-source').addEventListener('click', () => executeQuery('source'));
        document.getElementById('execute-target').addEventListener('click', () => executeQuery('target'));
        document.getElementById('execute-both').addEventListener('click', () => executeQuery('both'));

        function executeQuery(target) {
            const query = sqlQuery.value.trim();
            if (!query) {
                alert('Please enter a SQL query');
                return;
            }

            if (target === 'source' && !sourceDb.value) {
                alert('Please select a source database');
                return;
            }
            if (target === 'target' && !targetDb.value) {
                alert('Please select a target database');
                return;
            }
            if (target === 'both' && (!sourceDb.value || !targetDb.value)) {
                alert('Please select both source and target databases');
                return;
            }

            // Show results section
            const resultsDiv = document.getElementById('query-results');
            resultsDiv.classList.remove('hidden');

            // Populate sample results
            const table = document.getElementById('results-table');
            table.innerHTML = `
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">1</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">John Doe</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">john@example.com</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">Active</span></td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">2</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jane Smith</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">jane@example.com</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">Active</span></td>
                </tr>
            </tbody>
        `;
        }

        // Database integrity check
        document.getElementById('run-db-integrity').addEventListener('click', function () {
            if (!sourceDb.value || !targetDb.value) {
                alert('Please select both source and target databases');
                return;
            }

            runDbIntegrityCheck();
        });

        function runDbIntegrityCheck() {
            const statusDiv = document.getElementById('db-integrity-status');
            const comparisonDiv = document.getElementById('schema-comparison');

            statusDiv.classList.remove('hidden');
            comparisonDiv.classList.add('hidden');

            // Simulate API call
            setTimeout(() => {
                statusDiv.classList.add('hidden');
                comparisonDiv.classList.remove('hidden');

                // Populate sample results
                const tableBody = document.getElementById('schema-table-body');
                tableBody.innerHTML = `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">users</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15,234</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15,100</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-red-600">❌ Count mismatch</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="showSchemaDiff('users')" class="text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Schema
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">products</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5,432</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5,432</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">✅ Match</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="showSchemaDiff('products')" class="text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Schema
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">orders</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">89,123</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">89,123</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-yellow-600">⚠️ Schema diff</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="showSchemaDiff('orders')" class="text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Schema
                        </button>
                    </td>
                </tr>
            `;
            }, 3000);
        }

        // Schema diff viewer
        window.showSchemaDiff = function (tableName) {
            const diffViewer = document.getElementById('schema-diff-viewer');
            const tableNameEl = document.getElementById('schema-table-name');
            const sourceSchema = document.getElementById('source-schema');
            const targetSchema = document.getElementById('target-schema');

            tableNameEl.textContent = `Table: ${tableName}`;
            diffViewer.classList.remove('hidden');

            // Sample schema content
            if (tableName === 'orders') {
                sourceSchema.textContent = `CREATE TABLE orders
                                            (
                                                id         INT AUTO_INCREMENT,
                                                user_id    INT,
                                                total      DECIMAL(10, 2),
                                                status     VARCHAR(20),
                                                created_at TIMESTAMP,
                                                updated_at TIMESTAMP,
                                                PRIMARY KEY (id)
                                            );`;
                targetSchema.textContent = `CREATE TABLE orders
                                            (
                                                id         INT AUTO_INCREMENT,
                                                user_id    INT,
                                                total      DECIMAL(8, 2),
                                                status     VARCHAR(20),
                                                -- missing created_at
                                                updated_at TIMESTAMP,
                                                PRIMARY KEY (id)
                                            );`;
            }

            // Scroll to diff viewer
            diffViewer.scrollIntoView({behavior: 'smooth'});
        };

        // Close schema diff viewer
        document.getElementById('close-schema-diff').addEventListener('click', function () {
            document.getElementById('schema-diff-viewer').classList.add('hidden');
        });
    });
</script>