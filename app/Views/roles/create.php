<?php
$active = 'roles';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Create New Role</h1>
            <p class="text-gray-600 mt-1">Add a new role to the system</p>
        </div>
        <a href="/roles" class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Roles
        </a>
    </div>

    <!-- Create Role Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Role Information</h3>
        </div>
        
        <form method="POST" action="/roles" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Role Name *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= $_POST['name'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Content Moderator">
                    <p class="mt-1 text-xs text-gray-500">Human-readable name for the role</p>
                </div>

                <!-- Slug Field -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Role Slug *</label>
                    <input type="text" id="slug" name="slug" required
                           value="<?= $_POST['slug'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., content-moderator">
                    <p class="mt-1 text-xs text-gray-500">Unique identifier (lowercase, hyphens allowed)</p>
                </div>
            </div>

            <!-- Description Field -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                          placeholder="Describe what this role is for"><?= $_POST['description'] ?? '' ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Optional description of what this role allows users to do</p>
            </div>

            <!-- System Role Field -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" id="is_system" name="is_system" value="1"
                           <?= ($_POST['is_system'] ?? '') === '1' ? 'checked' : '' ?>
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm text-gray-700">This is a system role</span>
                </label>
                <p class="mt-1 text-xs text-gray-500">System roles are protected and cannot be deleted</p>
            </div>

            <!-- Permissions Section -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Assign Permissions</h4>
                
                <!-- Module Tabs -->
                <div class="border-b border-gray-200 mb-4">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <?php foreach ($modules as $module): ?>
                        <button type="button" 
                                onclick="showModule('<?= $module ?>')"
                                class="module-tab whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm <?= $module === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?>"
                                data-module="<?= $module ?>">
                            <?= ucfirst($module) ?>
                        </button>
                        <?php endforeach; ?>
                    </nav>
                </div>

                <!-- Permissions by Module -->
                <?php foreach ($modules as $module): ?>
                <div id="module-<?= $module ?>" class="module-content <?= $module === 'users' ? '' : 'hidden' ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($permissions as $permission): ?>
                            <?php if ($permission->module === $module): ?>
                            <label class="flex items-start p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="<?= $permission->id ?>"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-1">
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900"><?= $permission->name ?></div>
                                    <div class="text-xs text-gray-500"><?= $permission->description ?: 'No description' ?></div>
                                    <code class="text-xs text-gray-400 mt-1 block"><?= $permission->slug ?></code>
                                </div>
                            </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Quick Actions -->
                <div class="mt-4 flex space-x-2">
                    <button type="button" onclick="selectAllPermissions()" class="text-sm text-blue-600 hover:text-blue-800">
                        <i class="fas fa-check-double mr-1"></i>Select All
                    </button>
                    <button type="button" onclick="deselectAllPermissions()" class="text-sm text-gray-600 hover:text-gray-800">
                        <i class="fas fa-times mr-1"></i>Deselect All
                    </button>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/roles" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Create Role
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-generate slug from name
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const slug = name.toLowerCase()
        .replace(/[^a-z0-9\s]/g, '') // Remove special characters
        .replace(/\s+/g, '-') // Replace spaces with hyphens
        .trim();
    
    document.getElementById('slug').value = slug;
});

// Module tab functionality
function showModule(moduleName) {
    // Hide all module content
    document.querySelectorAll('.module-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show selected module content
    document.getElementById('module-' + moduleName).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.module-tab').forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Highlight active tab
    const activeTab = document.querySelector(`[data-module="${moduleName}"]`);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-blue-500', 'text-blue-600');
}

// Quick actions
function selectAllPermissions() {
    document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
        checkbox.checked = true;
    });
}

function deselectAllPermissions() {
    document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
}

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const slug = document.getElementById('slug').value.trim();
    
    if (name.length < 3) {
        e.preventDefault();
        alert('Role name must be at least 3 characters long');
        return false;
    }
    
    if (slug.length < 3) {
        e.preventDefault();
        alert('Role slug must be at least 3 characters long');
        return false;
    }
    
    if (!/^[a-z0-9-]+$/.test(slug)) {
        e.preventDefault();
        alert('Role slug can only contain lowercase letters, numbers, and hyphens');
        return false;
    }
});
</script>
