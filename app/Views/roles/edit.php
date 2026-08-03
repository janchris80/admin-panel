<?php
$active = 'roles';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Role</h1>
            <p class="text-gray-600 mt-1">Update role information and permissions</p>
        </div>
        <div class="flex space-x-3">
            <a href="/roles/<?= $role->id ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                <i class="fas fa-eye mr-2"></i>
                View Role
            </a>
            <a href="/roles" class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Roles
            </a>
        </div>
    </div>

    <!-- Edit Role Form -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Role Information</h3>
        </div>
        
        <form method="POST" action="/roles/<?= $role->id ?>" class="p-6 space-y-6">
            <?= \AppOld\Helpers\CSRF::getTokenField() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Role Name *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= htmlspecialchars($_POST['name'] ?? $role->name) ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                           placeholder="e.g., Content Moderator">
                    <p class="mt-1 text-xs text-gray-500">Human-readable name for the role</p>
                </div>

                <!-- Slug Field -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Role Slug *</label>
                    <input type="text" id="slug" name="slug" required
                           value="<?= htmlspecialchars($_POST['slug'] ?? $role->slug) ?>"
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
                          placeholder="Describe what this role is for"><?= htmlspecialchars($_POST['description'] ?? $role->description) ?></textarea>
                <p class="mt-1 text-xs text-gray-500">Optional description of what this role allows users to do</p>
            </div>

            <!-- System Role Field -->
            <div>
                <label class="flex items-center">
                    <input type="checkbox" id="is_system" name="is_system" value="1"
                           <?= ($_POST['is_system'] ?? $role->is_system) ? 'checked' : '' ?>
                           <?= $role->is_system ? 'disabled' : '' ?>
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded <?= $role->is_system ? 'opacity-50 cursor-not-allowed' : '' ?>">
                    <span class="ml-2 text-sm text-gray-700">This is a system role</span>
                </label>
                <p class="mt-1 text-xs text-gray-500">
                    <?php if ($role->is_system): ?>
                        System roles are protected and cannot be modified
                    <?php else: ?>
                        System roles are protected and cannot be deleted
                    <?php endif; ?>
                </p>
            </div>

            <!-- Role Details -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Role Details</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Role ID</p>
                        <p class="text-lg font-semibold text-gray-900">#<?= $role->id ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Created</p>
                        <p class="text-lg font-semibold text-gray-900"><?= date('M j, Y', strtotime($role->created_at)) ?></p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm font-medium text-gray-700">Last Updated</p>
                        <p class="text-lg font-semibold text-gray-900"><?= $role->updated_at ? date('M j, Y', strtotime($role->updated_at)) : 'Never' ?></p>
                    </div>
                </div>
            </div>

            <!-- Permissions Section -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-md font-medium text-gray-900 mb-4">Assign Permissions</h4>
                
                <!-- Debug Info -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-4">
                    <p class="text-sm text-yellow-800">
                        <strong>Debug Info:</strong><br>
                        Total Permissions: <?= count($permissions) ?><br>
                        Total Modules: <?= count($modules) ?><br>
                        Current Role Permissions: <?= count($rolePermissionIds) ?><br>
                        Modules: <?= implode(', ', $modules) ?>
                    </p>
                </div>
                
                <!-- Module Tabs -->
                <?php if (!empty($modules) && !empty($permissions)): ?>
                <div class="border-b border-gray-200 mb-4">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <?php foreach ($modules as $module): ?>
                        <button type="button" 
                                onclick="showModule('<?= $module ?>')"
                                class="module-tab whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm <?= $module === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?>"
                                data-module="<?= $module ?>">
                            <?= ucfirst($module) ?>
                            <span class="ml-2 bg-gray-100 text-gray-900 py-0.5 px-2.5 rounded-full text-xs">
                                <?= count(array_filter($permissions, fn($p) => $p->module === $module)) ?>
                            </span>
                        </button>
                        <?php endforeach; ?>
                    </nav>
                </div>
                <?php else: ?>
                <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-4">
                    <p class="text-sm text-red-800">
                        <strong>⚠️ No Permissions Available:</strong><br>
                        There are no permissions in the database. Please create some permissions first.
                    </p>
                    <a href="/permissions/create" class="inline-flex items-center px-3 py-2 mt-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Permission
                    </a>
                </div>
                <?php endif; ?>

                <!-- Permissions by Module -->
                <?php if (!empty($modules) && !empty($permissions)): ?>
                <?php foreach ($modules as $module): ?>
                <div id="module-<?= $module ?>" class="module-content <?= $module === 'users' ? '' : 'hidden' ?>">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($permissions as $permission): ?>
                            <?php if ($permission->module === $module): ?>
                            <label class="flex items-start p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer <?= in_array($permission->id, $rolePermissionIds) ? 'bg-blue-50 border-blue-200' : '' ?>">
                                <input type="checkbox" name="permissions[]" value="<?= $permission->id ?>"
                                       <?= in_array($permission->id, $rolePermissionIds) ? 'checked' : '' ?>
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
                <?php endif; ?>

                <!-- Quick Actions -->
                <?php if (!empty($modules) && !empty($permissions)): ?>
                <div class="mt-4 flex space-x-2">
                    <button type="button" onclick="selectAllPermissions()" class="text-sm text-blue-600 hover:text-blue-800">
                        <i class="fas fa-check-double mr-1"></i>Select All
                    </button>
                    <button type="button" onclick="deselectAllPermissions()" class="text-sm text-gray-600 hover:text-gray-800">
                        <i class="fas fa-times mr-1"></i>Deselect All
                    </button>
                    <button type="button" onclick="selectCurrentPermissions()" class="text-sm text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-undo mr-1"></i>Restore Current
                    </button>
                </div>
                <?php endif; ?>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-gray-200">
                <a href="/roles/<?= $role->id ?>" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Store current permissions for restore functionality
const currentPermissions = <?= json_encode($rolePermissionIds) ?>;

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

function selectCurrentPermissions() {
    document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
        const permissionId = parseInt(checkbox.value);
        checkbox.checked = currentPermissions.includes(permissionId);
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
