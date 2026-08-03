<?php
$active = 'permissions';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Permission</h1>
            <p class="text-gray-600 mt-1">Update permission information and settings</p>
        </div>
        <a href="/permissions" class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Permissions
        </a>
    </div>

    <!-- Edit Permission Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Permission Information</h3>
        </div>
        
        <form method="POST" action="/permissions/<?= $permission->id ?>" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Permission Name *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= htmlspecialchars($_POST['name'] ?? $permission->name) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., View Users">
                    <p class="mt-1 text-xs text-gray-500">Human-readable name for the permission</p>
                </div>

                <!-- Slug Field -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Permission Slug *</label>
                    <input type="text" id="slug" name="slug" required
                           value="<?= htmlspecialchars($_POST['slug'] ?? $permission->slug) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., users.view">
                    <p class="mt-1 text-xs text-gray-500">Unique identifier (lowercase, dots allowed)</p>
                </div>
            </div>

            <!-- Module Field -->
            <div>
                <label for="module" class="block text-sm font-medium text-gray-700 mb-2">Module</label>
                <select id="module" name="module"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    <option value="users" <?= ($_POST['module'] ?? $permission->module) === 'users' ? 'selected' : '' ?>>Users</option>
                    <option value="roles" <?= ($_POST['module'] ?? $permission->module) === 'roles' ? 'selected' : '' ?>>Roles</option>
                    <option value="permissions" <?= ($_POST['module'] ?? $permission->module) === 'permissions' ? 'selected' : '' ?>>Permissions</option>
                    <option value="system" <?= ($_POST['module'] ?? $permission->module) === 'system' ? 'selected' : '' ?>>System</option>
                    <option value="general" <?= ($_POST['module'] ?? $permission->module) === 'general' ? 'selected' : '' ?>>General</option>
                </select>
                <p class="mt-1 text-xs text-gray-500">Group permissions by module for better organization</p>
            </div>

            <!-- Description Field -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                          placeholder="Describe what this permission allows users to do"><?= htmlspecialchars($_POST['description'] ?? $permission->description) ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Optional description of what this permission controls</p>
            </div>

            <!-- Permission Details -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Permission Details</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Permission ID</p>
                        <p class="text-lg font-semibold text-gray-900">#<?= $permission->id ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Created</p>
                        <p class="text-lg font-semibold text-gray-900"><?= date('M j, Y', strtotime($permission->created_at)) ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Last Updated</p>
                        <p class="text-lg font-semibold text-gray-900"><?= $permission->updated_at ? date('M j, Y', strtotime($permission->updated_at)) : 'Never' ?></p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/permissions" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Update Permission
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const slug = document.getElementById('slug').value.trim();
    
    if (name.length < 3) {
        e.preventDefault();
        alert('Permission name must be at least 3 characters long');
        return false;
    }
    
    if (slug.length < 3) {
        e.preventDefault();
        alert('Permission slug must be at least 3 characters long');
        return false;
    }
    
    if (!/^[a-z0-9.]+$/.test(slug)) {
        e.preventDefault();
        alert('Permission slug can only contain lowercase letters, numbers, and dots');
        return false;
    }
});
</script>
