<?php

$active = 'migration_files';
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

    <!-- Source & Target Selection -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Source & Target Selection</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="source_system" class="block text-sm font-medium text-gray-700 mb-2">Source System</label>
                <select id="source_system" name="source_system"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select source system</option>
                    <?php
                    foreach ($systems as $system): ?>
                        <?php
                        if ($system->is_source): ?>
                            <option value="<?= $system->id ?>"><?= ($system->name) ?> (<?= ($system->directory_path) ?>
                                )
                            </option>
                        <?php
                        endif; ?>
                    <?php
                    endforeach; ?>
                </select>
            </div>
            <div>
                <label for="target_systems" class="block text-sm font-medium text-gray-700 mb-2">Target Systems</label>
                <div class="space-y-2 max-h-32 overflow-y-auto border border-gray-300 rounded-md p-2">
                    <?php
                    foreach ($systems as $system): ?>
                        <?php
                        if ($system->is_target): ?>
                            <label class="flex items-center">
                                <input type="checkbox" name="target_systems[]" value="<?= $system->id ?>"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700"><?= ($system->name) ?></span>
                                <span class="ml-1 text-xs text-gray-500">(<?= ($system->environment) ?>)</span>
                            </label>
                        <?php
                        endif; ?>
                    <?php
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Manual Upload Section -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Manual File Upload</h3>

        <!-- Drag & Drop Zone -->
        <div id="drop-zone"
             class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-gray-400 transition-colors cursor-pointer">
            <div class="space-y-4">
                <div class="mx-auto h-12 w-12 text-gray-400">
                    <i class="fas fa-cloud-upload-alt text-4xl"></i>
                </div>
                <div>
                    <p class="text-lg font-medium text-gray-900">Drop files here to upload</p>
                    <p class="text-sm text-gray-500">or <span
                                class="text-blue-600 hover:text-blue-500">browse files</span></p>
                </div>
                <input type="file" id="file-input" multiple class="hidden"
                       accept=".php,.html,.css,.js,.json,.xml,.yml,.yaml,.env,.conf,.htaccess">
            </div>
        </div>

        <!-- Upload Progress -->
        <div id="upload-progress" class="hidden mt-4">
            <div class="bg-gray-200 rounded-full h-2">
                <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                     style="width: 0%"></div>
            </div>
            <p id="progress-text" class="text-sm text-gray-600 mt-1">Uploading...</p>
        </div>

        <!-- Uploaded Files List -->
        <div id="uploaded-files" class="mt-6 hidden">
            <h4 class="text-md font-medium text-gray-900 mb-3">Uploaded Files</h4>
            <div id="files-list" class="space-y-2">
                <!-- Files will be populated here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Integrity Check Section -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">File Integrity Check</h3>
            <button id="run-integrity-check"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-shield-alt mr-2"></i>Run Integrity Check
            </button>
        </div>

        <!-- Integrity Check Status -->
        <div id="integrity-status" class="hidden mb-4">
            <div class="flex items-center space-x-2">
                <div id="integrity-spinner" class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                <span id="integrity-text" class="text-sm text-gray-600">Running integrity check...</span>
            </div>
        </div>

        <!-- Integrity Results Table -->
        <div id="integrity-results" class="hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            File
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Source
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Staging
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Production
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                    </thead>
                    <tbody id="integrity-table-body" class="bg-white divide-y divide-gray-200">
                    <!-- Results will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- File Diff Viewer -->
    <div id="diff-viewer" class="bg-white shadow-sm rounded-lg p-6 hidden">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">File Comparison</h3>
            <button id="close-diff" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- File Info -->
        <div class="mb-4 p-3 bg-gray-50 rounded-md">
            <div class="flex items-center justify-between">
                <span id="diff-file-name" class="font-medium text-gray-900"></span>
                <div class="flex space-x-2">
                    <button id="copy-diff"
                            class="px-3 py-1 text-xs bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        <i class="fas fa-copy mr-1"></i>Copy
                    </button>
                    <button id="download-diff"
                            class="px-3 py-1 text-xs bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                        <i class="fas fa-download mr-1"></i>Download
                    </button>
                </div>
            </div>
        </div>

        <!-- Diff Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Source</h4>
                <div class="border rounded-md">
                    <pre id="source-content"
                         class="p-4 text-sm bg-gray-50 overflow-auto max-h-96 whitespace-pre-wrap"></pre>
                </div>
            </div>
            <div>
                <h4 class="text-sm font-medium text-gray-700 mb-2">Target</h4>
                <div class="border rounded-md">
                    <pre id="target-content"
                         class="p-4 text-sm bg-gray-50 overflow-auto max-h-96 whitespace-pre-wrap"></pre>
                </div>
            </div>
        </div>

        <!-- Diff Actions -->
        <div class="mt-4 flex justify-center space-x-3">
            <button id="push-to-target"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                <i class="fas fa-arrow-right mr-2"></i>Push to Target
            </button>
            <button id="pull-from-source"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                <i class="fas fa-arrow-left mr-2"></i>Pull from Source
            </button>
            <button id="sync-both-ways"
                    class="px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700">
                <i class="fas fa-sync mr-2"></i>Sync Both Ways
            </button>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900">Deployment Actions</h3>
            <div class="flex space-x-3">
                <button id="backup-first"
                        class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>Backup First
                </button>
                <button id="deploy-all"
                        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                    <i class="fas fa-rocket mr-2"></i>Deploy All
                </button>
                <button id="revert-changes"
                        class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition-colors">
                    <i class="fas fa-undo mr-2"></i>Revert
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for File Operations -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const uploadProgress = document.getElementById('upload-progress');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const uploadedFiles = document.getElementById('uploaded-files');
        const filesList = document.getElementById('files-list');

        // Drag and Drop functionality
        dropZone.addEventListener('click', () => fileInput.click());
        dropZone.addEventListener('dragover', handleDragOver);
        dropZone.addEventListener('drop', handleDrop);
        fileInput.addEventListener('change', handleFileSelect);

        function handleDragOver(e) {
            e.preventDefault();
            dropZone.classList.add('border-blue-400', 'bg-blue-50');
        }

        function handleDrop(e) {
            e.preventDefault();
            dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            const files = e.dataTransfer.files;
            handleFiles(files);
        }

        function handleFileSelect(e) {
            const files = e.target.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            if (files.length === 0) return;

            uploadProgress.classList.remove('hidden');
            uploadedFiles.classList.remove('hidden');

            Array.from(files).forEach((file, index) => {
                uploadFile(file, index, files.length);
            });
        }

        function uploadFile(file, index, total) {
            // Simulate file upload
            const formData = new FormData();
            formData.append('file', file);

            // Update progress
            const progress = ((index + 1) / total) * 100;
            progressBar.style.width = progress + '%';
            progressText.textContent = `Uploading ${file.name} (${index + 1}/${total})`;

            // Add file to list
            const fileElement = document.createElement('div');
            fileElement.className = 'flex items-center justify-between p-3 bg-gray-50 rounded-md';
            fileElement.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-file text-gray-400 mr-3"></i>
                <span class="text-sm font-medium text-gray-900">${file.name}</span>
                <span class="ml-2 text-xs text-gray-500">(${formatFileSize(file.size)})</span>
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xs text-green-600">✓ Uploaded</span>
                <button onclick="removeFile(this)" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash text-xs"></i>
                </button>
            </div>
        `;
            filesList.appendChild(fileElement);

            // Hide progress when done
            if (index === total - 1) {
                setTimeout(() => {
                    uploadProgress.classList.add('hidden');
                    progressText.textContent = 'Upload complete!';
                }, 500);
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Integrity Check functionality
        document.getElementById('run-integrity-check').addEventListener('click', function () {
            const sourceSystem = document.getElementById('source_system').value;
            const targetSystems = Array.from(document.querySelectorAll('input[name="target_systems[]"]:checked')).map(cb => cb.value);

            if (!sourceSystem) {
                alert('Please select a source system');
                return;
            }

            if (targetSystems.length === 0) {
                alert('Please select at least one target system');
                return;
            }

            runIntegrityCheck(sourceSystem, targetSystems);
        });

        function runIntegrityCheck(sourceId, targetIds) {
            const statusDiv = document.getElementById('integrity-status');
            const resultsDiv = document.getElementById('integrity-results');

            statusDiv.classList.remove('hidden');
            resultsDiv.classList.add('hidden');

            // Simulate API call
            setTimeout(() => {
                statusDiv.classList.add('hidden');
                resultsDiv.classList.remove('hidden');

                // Populate sample results
                const tableBody = document.getElementById('integrity-table-body');
                tableBody.innerHTML = `
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">config.php</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">✓ Match</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-red-600">✗ Diff</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-yellow-600">⚠ Missing</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="showDiff('config.php')" class="text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Diff
                        </button>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">index.html</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">✓ Match</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-green-600">✓ Match</span></td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="text-yellow-600">⚠ Outdated</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="showDiff('index.html')" class="text-blue-600 hover:text-blue-900 text-sm">
                            <i class="fas fa-eye mr-1"></i>View Diff
                        </button>
                    </td>
                </tr>
            `;
            }, 2000);
        }

        // Diff viewer functionality
        window.showDiff = function (filename) {
            const diffViewer = document.getElementById('diff-viewer');
            const fileName = document.getElementById('diff-file-name');
            const sourceContent = document.getElementById('source-content');
            const targetContent = document.getElementById('target-content');

            fileName.textContent = filename;
            diffViewer.classList.remove('hidden');

            // Sample diff content
            if (filename === 'config.php') {
                sourceContent.textContent = `<?php
                $host = 'prod.db';
                $debug = false;
                $version = '2.1';
                ?>`;
                targetContent.textContent = `<?php
                $host = 'staging.db';
                $debug = true;
                $version = '2.0';
                ?>`;
            }

            // Scroll to diff viewer
            diffViewer.scrollIntoView({behavior: 'smooth'});
        };

        // Close diff viewer
        document.getElementById('close-diff').addEventListener('click', function () {
            document.getElementById('diff-viewer').classList.add('hidden');
        });
    });

    function removeFile(button) {
        button.closest('div').remove();
    }
</script>