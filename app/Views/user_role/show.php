<?php
$active = 'user_role';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center space-x-3">
                <a href="/user-role" class="text-blue-600 hover:text-blue-800 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to User-Role Management
                </a>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Manage Roles for <?= $user->getName() ?></h1>
            <p class="text-gray-600 mt-1">Assign and manage roles for this user</p>
        </div>
        <div class="flex space-x-3">
            <button onclick="showSyncRolesModal()" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                <i class="fas fa-sync-alt mr-2"></i>
                Sync All Roles
            </button>
        </div>
    </div>

    <!-- User Information Card -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">User Information</h3>
        </div>
        <div class="px-6 py-4">
            <div class="flex items-center space-x-6">
                <div class="flex-shrink-0">
                    <div class="h-16 w-16 rounded-full bg-blue-500 flex items-center justify-center">
                        <span class="text-xl font-bold text-white">
                            <?= strtoupper(substr($user->getName(), 0, 1)) ?>
                        </span>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name</label>
                            <p class="text-sm text-gray-900"><?= $user->getName() ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="text-sm text-gray-900"><?= $user->email ?></p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">User ID</label>
                            <p class="text-sm text-gray-900">#<?= $user->id ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Roles Section -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Current Roles</h3>
            <p class="text-sm text-gray-600 mt-1">Roles currently assigned to this user</p>
        </div>
        <div class="px-6 py-4">
            <?php if (empty($userRoles)): ?>
                <div class="text-center py-8">
                    <i class="fas fa-user-tag text-gray-300 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg">No roles assigned</p>
                    <p class="text-gray-400 text-sm">This user doesn't have any roles yet</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($userRoles as $role): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900"><?= $role->name ?></h4>
                                    <p class="text-sm text-gray-500"><?= $role->description ?: 'No description' ?></p>
                                    <?php if ($role->is_system): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-2">
                                            <i class="fas fa-shield-alt mr-1"></i>System Role
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-4">
                                    <form method="POST" action="/user-role/remove" class="inline">
                                        <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                        <input type="hidden" name="role_id" value="<?= $role->id ?>">
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to remove the role \'<?= $role->name ?>\' from this user?')"
                                                class="text-red-600 hover:text-red-800 transition-colors"
                                                <?= count($userRoles) <= 1 ? 'disabled' : '' ?>
                                                title="<?= count($userRoles) <= 1 ? 'Cannot remove the last role' : 'Remove role' ?>">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Available Roles Section -->
    <?php if (!empty($availableRoles)): ?>
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Available Roles</h3>
            <p class="text-sm text-gray-600 mt-1">Roles that can be assigned to this user</p>
        </div>
        <div class="px-6 py-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($availableRoles as $role): ?>
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900"><?= $role->name ?></h4>
                                <p class="text-sm text-gray-500"><?= $role->description ?: 'No description' ?></p>
                                <?php if ($role->is_system): ?>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-2">
                                        <i class="fas fa-shield-alt mr-1"></i>System Role
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4">
                                <form method="POST" action="/user-role/assign" class="inline">
                                    <input type="hidden" name="user_id" value="<?= $user->id ?>">
                                    <input type="hidden" name="role_id" value="<?= $role->id ?>">
                                    <button type="submit" class="text-green-600 hover:text-green-800 transition-colors" title="Assign role">
                                        <i class="fas fa-plus-circle"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- No Available Roles Message -->
    <?php if (empty($availableRoles)): ?>
    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4">
            <div class="text-center py-8">
                <i class="fas fa-check-circle text-green-300 text-4xl mb-4"></i>
                <p class="text-gray-500 text-lg">All roles assigned</p>
                <p class="text-gray-400 text-sm">This user already has all available roles</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Sync Roles Modal -->
<div id="syncRolesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-purple-100">
                <i class="fas fa-sync-alt text-purple-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4 text-center">Sync User Roles</h3>
            <p class="text-sm text-gray-600 mt-2 text-center">This will replace all current roles with your selection</p>
            
            <form method="POST" action="/user-role/<?= $user->id ?>/sync" class="mt-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Roles</label>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        <?php foreach ($availableRoles as $role): ?>
                            <label class="flex items-center">
                                <input type="checkbox" name="roles[]" value="<?= $role->id ?>" 
                                       <?= in_array($role->id, array_column($userRoles, 'id')) ? 'checked' : '' ?>
                                       class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700"><?= $role->name ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <button type="button" onclick="closeSyncRolesModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors">
                        Sync Roles
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Sync roles modal
function showSyncRolesModal() {
    document.getElementById('syncRolesModal').classList.remove('hidden');
}

function closeSyncRolesModal() {
    document.getElementById('syncRolesModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('syncRolesModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeSyncRolesModal();
    }
});

// Auto-close modals on form submission
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
        }
    });
});
</script>
