<!-- File Integrity Check Section -->
<div class="bg-white shadow-sm rounded-lg p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-medium text-gray-900">File Integrity Check</h3>
        <div class="flex space-x-3">
            <button id="test-connection"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                <i class="fas fa-plug mr-2"></i>Test Connection
            </button>
            <button id="toggle-file-browser"
                    class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-folder-open mr-2"></i>Browse Files
            </button>
            <button id="run-integrity-check"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-shield-alt mr-2"></i>Run Integrity Check
            </button>
        </div>
    </div>

    <!-- File Browser Section -->
    <div id="file-browser-section" class="hidden mb-6">
        <div class="border rounded-lg p-4 bg-gray-50">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-2">
                    <span class="text-sm font-medium text-gray-700">Path:</span>
                    <div id="breadcrumb" class="flex items-center space-x-1 text-sm text-gray-600">
                        <span class="cursor-pointer hover:text-blue-600" onclick="navigateToPath('/')">/</span>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button id="refresh-files" class="px-2 py-1 text-xs bg-white border rounded hover:bg-gray-50">
                        <i class="fas fa-refresh"></i> Refresh
                    </button>
                    <button id="go-up" class="px-2 py-1 text-xs bg-white border rounded hover:bg-gray-50">
                        <i class="fas fa-level-up-alt"></i> Up
                    </button>
                </div>
            </div>

            <!-- File List Container -->
            <div id="file-list-container" class="max-h-64 overflow-y-auto border bg-white rounded">
                <div id="file-loading" class="hidden p-4 text-center">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="text-sm text-gray-600 mt-2">Loading files...</p>
                </div>
                <div id="file-list" class="divide-y divide-gray-200">
                    <!-- Files will be loaded here via AJAX -->
                </div>
            </div>

            <div class="flex items-center justify-between mt-3">
                <div class="flex items-center space-x-3">
                    <div class="flex space-x-2">
                        <button id="select-all-files" class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                            Select All
                        </button>
                        <button id="clear-all-files" class="px-3 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                            Clear All
                        </button>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="text" id="file-search" placeholder="Search files..." 
                               class="px-2 py-1 text-xs border rounded focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <button id="clear-search" class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                            Clear
                        </button>
                    </div>
                </div>
                <div id="selected-files-count" class="text-xs text-gray-600">
                    0 files selected
                </div>
            </div>
        </div>
    </div>

    <!-- Integrity Check Status -->
    <div id="integrity-status" class="hidden mb-4">
        <div class="flex items-center space-x-2 p-3 bg-blue-50 rounded-md">
            <div id="integrity-spinner" class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
            <span id="integrity-text" class="text-sm text-gray-700">Running integrity check...</span>
        </div>
        <div id="integrity-progress" class="mt-2 hidden">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-600 mt-1">
                <span id="progress-text">0%</span>
                <span id="progress-files">0 files processed</span>
            </div>
        </div>
    </div>

    <!-- Integrity Results -->
    <div id="integrity-results" class="hidden">
        <div class="mb-3">
            <span id="results-summary" class="text-sm text-gray-600"></span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        File
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Source
                    </th>
                    <th id="target-headers" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <!-- Target system headers will be dynamically added -->
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let selectedFiles = [];
        let currentPath = '/';
        let currentSourceId = null;

        // Initialize event listeners
        initializeIntegrityCheck();

        function initializeIntegrityCheck() {
            // Test connection
            document.getElementById('test-connection').addEventListener('click', testConnection);

            // Toggle file browser
            document.getElementById('toggle-file-browser').addEventListener('click', toggleFileBrowser);

            // File browser actions
            document.getElementById('refresh-files').addEventListener('click', refreshFiles);
            document.getElementById('go-up').addEventListener('click', goUpDirectory);
            document.getElementById('select-all-files').addEventListener('click', selectAllFiles);
            document.getElementById('clear-all-files').addEventListener('click', clearAllFiles);
            document.getElementById('file-search').addEventListener('input', filterFiles);
            document.getElementById('clear-search').addEventListener('click', clearSearch);

            // Run integrity check
            document.getElementById('run-integrity-check').addEventListener('click', runIntegrityCheck);

            // Listen for source system changes
            const sourceSelect = document.getElementById('source_system');
            if (sourceSelect) {
                sourceSelect.addEventListener('change', onSourceSystemChange);
            }
        }

        function testConnection() {
            const sourceSystem = document.getElementById('source_system').value;
            if (!sourceSystem) {
                alert('Please select a source system first');
                return;
            }

            const button = document.getElementById('test-connection');
            const originalText = button.innerHTML;
            api.showLoading(button, 'Testing...');

            // Test by trying to get file listing from root using api.js
            api.get('/api/files/listing', { system_id: sourceSystem, path: '/' })
                .then(response => {
                    api.handleResponse(response, 
                        (data) => {
                            alert('Connection successful! System is accessible.');
                        },
                        (message) => {
                            alert('Connection failed: ' + message);
                        }
                    );
                })
                .catch(error => {
                    console.error('Connection test error:', error);
                    alert('Connection test failed: ' + error.message);
                })
                .finally(() => {
                    api.hideLoading(button, originalText);
                });
        }

        function toggleFileBrowser() {
            const section = document.getElementById('file-browser-section');
            const button = document.getElementById('toggle-file-browser');

            if (section.classList.contains('hidden')) {
                section.classList.remove('hidden');
                button.innerHTML = '<i class="fas fa-folder mr-2"></i>Hide Files';
                loadCurrentDirectory();
            } else {
                section.classList.add('hidden');
                button.innerHTML = '<i class="fas fa-folder-open mr-2"></i>Browse Files';
            }
        }

        function onSourceSystemChange(e) {
            currentSourceId = e.target.value;
            currentPath = '/';

            // If file browser is visible, refresh it with new source
            if (!document.getElementById('file-browser-section').classList.contains('hidden')) {
                loadCurrentDirectory();
            }

            // Clear any existing results
            clearIntegrityResults();
        }

        function loadCurrentDirectory() {
            if (!currentSourceId) {
                alert('Please select a source system first');
                return;
            }

            showLoading(true);
            loadFilesFromSource(currentSourceId, currentPath);
        }

        function loadFilesFromSource(sourceId, path) {
            // Make API call to get file listing using api.js
            api.get('/api/files/listing', { system_id: sourceId, path: path })
                .then(response => {
                    api.handleResponse(response, 
                        (data) => {
                            renderFileList(data.files);
                            updateCurrentPath(data.path);
                        },
                        (message) => {
                            console.error('Error loading files:', message);
                            alert('Error loading files: ' + message);
                        }
                    );
                })
                .catch(error => {
                    console.error('Error loading files:', error);
                    alert('Error loading files: ' + error.message);
                })
                .finally(() => {
                    showLoading(false);
                });
        }

        function renderFileList(files) {
            const container = document.getElementById('file-list');
            container.innerHTML = '';

            files.forEach(file => {
                const fileElement = document.createElement('div');
                fileElement.className = 'flex items-center justify-between p-2 hover:bg-gray-50';

                const icon = file.type === 'directory' ? 'fa-folder' : 'fa-file';
                const iconColor = file.type === 'directory' ? 'text-blue-500' : 'text-gray-500';

                fileElement.innerHTML = `
                <div class="flex items-center flex-1">
                    <i class="fas ${icon} ${iconColor} mr-3"></i>
                    <div class="flex-1">
                        <span class="text-sm ${file.type === 'directory' ? 'font-medium cursor-pointer text-blue-600 hover:text-blue-800' : ''}" 
                              ${file.type === 'directory' ? `onclick="navigateToDirectory('${file.path}')"` : ''}>
                            ${file.name}
                        </span>
                        ${file.type === 'file' ? `
                            <div class="text-xs text-gray-500 mt-1">
                                ${file.size ? formatFileSize(file.size) : ''}
                                ${file.modified ? ' • ' + formatDate(file.modified) : ''}
                            </div>
                        ` : ''}
                    </div>
                </div>
                ${file.type === 'file' ? `
                    <label class="flex items-center">
                        <input type="checkbox" value="${file.path}" 
                               class="file-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                               onchange="updateSelectedFiles()">
                    </label>
                ` : ''}
            `;

                container.appendChild(fileElement);
            });
        }

        window.navigateToDirectory = function(path) {
            currentPath = path;
            loadCurrentDirectory();
        };

        window.updateSelectedFiles = function() {
            const checkboxes = document.querySelectorAll('.file-checkbox:checked');
            selectedFiles = Array.from(checkboxes).map(cb => cb.value);

            document.getElementById('selected-files-count').textContent =
                `${selectedFiles.length} files selected`;
        };

        function selectAllFiles() {
            document.querySelectorAll('.file-checkbox').forEach(cb => cb.checked = true);
            updateSelectedFiles();
        }

        function clearAllFiles() {
            document.querySelectorAll('.file-checkbox').forEach(cb => cb.checked = false);
            updateSelectedFiles();
        }

        function refreshFiles() {
            loadCurrentDirectory();
        }

        function goUpDirectory() {
            if (currentPath !== '/') {
                // Remove trailing slash and get parent directory
                const pathParts = currentPath.slice(0, -1).split('/');
                pathParts.pop();
                currentPath = pathParts.join('/') + '/';
                if (currentPath === '/') currentPath = '/';
                loadCurrentDirectory();
            }
        }

        function updateCurrentPath(path) {
            updateBreadcrumb(path);
        }

        function updateBreadcrumb(path) {
            const breadcrumb = document.getElementById('breadcrumb');
            breadcrumb.innerHTML = '';
            
            if (path === '/') {
                breadcrumb.innerHTML = '<span class="cursor-pointer hover:text-blue-600" onclick="navigateToPath(\'/\')">/</span>';
                return;
            }
            
            const parts = path.split('/').filter(part => part !== '');
            let currentPath = '';
            
            // Add root
            breadcrumb.innerHTML = '<span class="cursor-pointer hover:text-blue-600" onclick="navigateToPath(\'/\')">/</span>';
            
            // Add each directory
            parts.forEach((part, index) => {
                currentPath += '/' + part;
                const isLast = index === parts.length - 1;
                const separator = isLast ? '' : '<span class="text-gray-400">/</span>';
                
                breadcrumb.innerHTML += `
                    <span class="cursor-pointer hover:text-blue-600" onclick="navigateToPath('${currentPath}/')">
                        ${part}
                    </span>
                    ${separator}
                `;
            });
        }

        function navigateToPath(path) {
            currentPath = path;
            loadCurrentDirectory();
        }

        function showLoading(show) {
            const loading = document.getElementById('file-loading');
            const fileList = document.getElementById('file-list');

            if (show) {
                loading.classList.remove('hidden');
                fileList.classList.add('hidden');
            } else {
                loading.classList.add('hidden');
                fileList.classList.remove('hidden');
            }
        }

        function runIntegrityCheck() {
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

            // Show status
            const statusDiv = document.getElementById('integrity-status');
            const resultsDiv = document.getElementById('integrity-results');
            const statusText = document.getElementById('integrity-text');

            statusDiv.classList.remove('hidden');
            resultsDiv.classList.add('hidden');

            if (selectedFiles.length > 0) {
                statusText.textContent = `Running integrity check on ${selectedFiles.length} selected files...`;
            } else {
                statusText.textContent = 'Running full integrity check (this may take a while for large projects)...';
            }

            // Make API call to run integrity check using api.js
            const postData = {
                source_system_id: sourceSystem,
                target_system_ids: targetSystems,
                file_paths: selectedFiles.length > 0 ? selectedFiles : []
            };

            api.post('/api/files/integrity-check', postData)
                .then(response => {
                    api.handleResponse(response, 
                        (data) => {
                            performIntegrityCheck(data);
                        },
                        (message) => {
                            console.error('Error running integrity check:', message);
                            alert('Error running integrity check: ' + message);
                            statusDiv.classList.add('hidden');
                        }
                    );
                })
                .catch(error => {
                    console.error('Error running integrity check:', error);
                    alert('Error running integrity check: ' + error.message);
                    statusDiv.classList.add('hidden');
                });
        }

        function performIntegrityCheck(data) {
            const statusDiv = document.getElementById('integrity-status');
            const resultsDiv = document.getElementById('integrity-results');

            statusDiv.classList.add('hidden');
            resultsDiv.classList.remove('hidden');

            // Update summary
            const summary = `Showing results for ${data.summary.total_files} files from ${data.summary.source_system} to ${data.summary.target_systems.join(', ')}`;
            document.getElementById('results-summary').textContent = summary;

            // Build target headers dynamically
            const targetHeaders = document.getElementById('target-headers');
            targetHeaders.innerHTML = '';
            data.summary.target_systems.forEach(targetName => {
                const th = document.createElement('th');
                th.className = 'px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider';
                th.textContent = targetName;
                targetHeaders.appendChild(th);
            });

            renderIntegrityResults(data.results);
        }

        function renderIntegrityResults(results) {
            const tableBody = document.getElementById('integrity-table-body');
            tableBody.innerHTML = '';

            results.forEach((result, index) => {
                const row = document.createElement('tr');
                row.className = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';

                // File name
                let rowHtml = `
                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">${result.file_name}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    ${getSourceStatusHtml(result.source_system)}
                </td>
            `;

                // Target columns
                result.target_systems.forEach((targetSystem) => {
                    rowHtml += `<td class="px-4 py-3 whitespace-nowrap">${getTargetStatusHtml(targetSystem)}</td>`;
                });

                // Actions
                rowHtml += `
                <td class="px-4 py-3 whitespace-nowrap">
                    <button onclick="showFileDiff('${result.file_path}', [${result.target_systems.map(t => t.id).join(',')}])" 
                            class="text-blue-600 hover:text-blue-900 text-sm mr-3">
                        <i class="fas fa-eye mr-1"></i>View Diff
                    </button>
                </td>
            `;

                row.innerHTML = rowHtml;
                tableBody.appendChild(row);
            });
        }

        function getSourceStatusHtml(sourceSystem) {
            if (sourceSystem.status === 'exists') {
                return '<span class="text-green-600"><i class="fas fa-check"></i> Source</span>';
            } else if (sourceSystem.status === 'error') {
                return `<span class="text-red-600"><i class="fas fa-times"></i> Error: ${sourceSystem.error}</span>`;
            } else {
                return '<span class="text-gray-500"><i class="fas fa-question"></i> Unknown</span>';
            }
        }

        function getTargetStatusHtml(targetSystem) {
            switch (targetSystem.diff_status) {
                case 'match':
                    return '<span class="text-green-600"><i class="fas fa-check"></i> Match</span>';
                case 'diff':
                    return '<span class="text-red-600"><i class="fas fa-times"></i> Diff</span>';
                case 'missing':
                    return '<span class="text-yellow-600"><i class="fas fa-exclamation-triangle"></i> Missing</span>';
                case 'error':
                    return `<span class="text-red-600"><i class="fas fa-times"></i> Error: ${targetSystem.error}</span>`;
                default:
                    return '<span class="text-gray-500"><i class="fas fa-question"></i> Unknown</span>';
            }
        }

        window.showFileDiff = function(filePath, targetIds) {
            // Get source system ID from the current selection
            const sourceSystemId = document.getElementById('source_system').value;
            if (!sourceSystemId) {
                alert('Please select a source system first');
                return;
            }

            // Get file content from source system using api.js
            api.get('/api/files/content', { system_id: sourceSystemId, file_path: filePath })
                .then(response => {
                    api.handleResponse(response, 
                        (data) => {
                            // For now, show the content in a simple modal
                            // In a full implementation, this would open the diff viewer
                            showFileContentModal(filePath, data.content, targetIds);
                        },
                        (message) => {
                            alert('Error loading file content: ' + message);
                        }
                    );
                })
                .catch(error => {
                    console.error('Error loading file content:', error);
                    alert('Error loading file content: ' + error.message);
                });
        };

        function showFileContentModal(filePath, content, targetIds) {
            // Create a simple modal to show file content
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
            modal.innerHTML = `
                <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">File Content: ${filePath}</h3>
                        <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        <pre class="text-sm bg-gray-50 p-4 rounded border whitespace-pre-wrap">${escapeHtml(content)}</pre>
                    </div>
                    <div class="mt-4 text-sm text-gray-600">
                        <p>Target systems: ${targetIds.join(', ')}</p>
                        <p class="mt-2">Note: This is a simplified view. The full diff viewer would show side-by-side comparison.</p>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        function formatDate(timestamp) {
            if (!timestamp) return '';
            const date = new Date(timestamp * 1000);
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
        }

        function clearIntegrityResults() {
            document.getElementById('integrity-results').classList.add('hidden');
            document.getElementById('integrity-status').classList.add('hidden');
        }

        function filterFiles() {
            const searchTerm = document.getElementById('file-search').value.toLowerCase();
            const fileItems = document.querySelectorAll('#file-list > div');
            
            fileItems.forEach(item => {
                const fileName = item.querySelector('span').textContent.toLowerCase();
                if (fileName.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function clearSearch() {
            document.getElementById('file-search').value = '';
            filterFiles();
        }
    });
</script>