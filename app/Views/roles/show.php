<?php
$active = 'roles';
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Role Details</h1>
            <p class="text-gray-600 mt-1">View role information and assigned permissions</p>
        </div>
        <div class="flex space-x-3">
            <a href="/roles/<?= $role->id ?>/edit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <i class="fas fa-edit mr-2"></i>
                Edit Role
            </a>
            <a href="/roles" class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Roles
            </a>
        </div>
    </div>

    <!-- Role Information -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Role Information</h3>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Role Name</h4>
                    <p class="text-lg font-semibold text-gray-900"><?= $role->name ?></p>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Role Slug</h4>
                    <code class="text-sm bg-gray-100 px-3 py-2 rounded font-mono"><?= $role->slug ?></code>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Role Type</h4>
                    <?php if ($role->is_system): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <i class="fas fa-shield-alt mr-2"></i>System Role
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-user mr-2"></i>Custom Role
                        </span>
                    <?php endif; ?>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Created</h4>
                    <p class="text-sm text-gray-900"><?= date('M j, Y \a\t g:i A', strtotime($role->created_at)) ?></p>
                </div>
            </div>
            
            <?php if ($role->description): ?>
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                <p class="text-gray-900"><?= htmlspecialchars($role->description) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Role Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Permissions</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= count($permissions) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                        <i class="fas fa-users text-white"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Assigned Users</p>
                    <p class="text-2xl font-semibold text-gray-900"><?= count($users) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                        <i class="fas fa-cog text-white"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Modules</p>
                    <p class="text-2xl font-semibold text-gray-900">
                        <?php 
                        $modules = array_unique(array_column($permissions, 'module'));
                        echo count($modules);
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions Section -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Assigned Permissions</h3>
            <p class="text-sm text-gray-600 mt-1">Permissions granted to users with this role</p>
        </div>
        
        <?php if (empty($permissions)): ?>
        <div class="p-6 text-center">
            <div class="text-gray-500">
                <i class="fas fa-shield-alt text-4xl mb-4"></i>
                <p class="text-lg font-medium">No permissions assigned</p>
                <p class="text-sm">This role doesn't have any permissions yet.</p>
            </div>
        </div>
        <?php else: ?>
        <div class="p-6">
            <!-- Module Tabs -->
            <?php 
            $modules = array_unique(array_column($permissions, 'module'));
            if (count($modules) > 1): 
            ?>
            <div class="border-b border-gray-200 mb-6">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <?php foreach ($modules as $index => $module): ?>
                    <button type="button" 
                            onclick="showPermissionModule('<?= $module ?>')"
                            class="permission-tab whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm <?= $index === 0 ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' ?>"
                            data-module="<?= $module ?>">
                        <?= ucfirst($module) ?>
                        <span class="ml-2 bg-gray-100 text-gray-900 py-0.5 px-2.5 rounded-full text-xs">
                            <?= count(array_filter($permissions, fn($p) => $p->module === $module)) ?>
                        </span>
                    </button>
                    <?php endforeach; ?>
                </nav>
            </div>
            <?php endif; ?>

            <!-- Permissions by Module -->
            <?php foreach ($modules as $index => $module): ?>
            <div id="permission-module-<?= $module ?>" class="permission-content <?= $index === 0 ? '' : 'hidden' ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($permissions as $permission): ?>
                        <?php if ($permission->module === $module): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900"><?= $permission->name ?></h4>
                                    <?php if ($permission->description): ?>
                                    <p class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($permission->description) ?></p>
                                    <?php endif; ?>
                                    <code class="text-xs text-gray-400 mt-2 block"><?= $permission->slug ?></code>
                                </div>
                                <div class="ml-3">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?= ucfirst($permission->module) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Users Section -->
    <div class="bg-white shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Users with This Role</h3>
            <p class="text-sm text-gray-600 mt-1">Users currently assigned to this role</p>
        </div>
        
        <?php if (empty($users)): ?>
        <div class="p-6 text-center">
            <div class="text-gray-500">
                <i class="fas fa-users text-4xl mb-4"></i>
                <p class="text-lg font-medium">No users assigned</p>
                <p class="text-sm">This role hasn't been assigned to any users yet.</p>
            </div>
        </div>
        <?php else: ?>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center">
                                            <span class="text-sm font-medium text-white">
                                                <?= strtoupper(substr($user->getName(), 0, 1)) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900"><?= $user->getName() ?></div>
                                        <div class="text-sm text-gray-500">ID: <?= $user->id ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900"><?= $user->email ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-circle text-xs mr-1"></i>Active
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="/users/<?= $user->id ?>/edit" class="text-blue-600 hover:text-blue-900 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Permission module tab functionality
function showPermissionModule(moduleName) {
    // Hide all permission content
    document.querySelectorAll('.permission-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show selected permission content
    document.getElementById('permission-module-' + moduleName).classList.remove('hidden');
    
    // Update tab styles
    document.querySelectorAll('.permission-tab').forEach(tab => {
        tab.classList.remove('border-blue-500', 'text-blue-600');
        tab.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Highlight active tab
    const activeTab = document.querySelector(`[data-module="${moduleName}"]`);
    activeTab.classList.remove('border-transparent', 'text-gray-500');
    activeTab.classList.add('border-blue-500', 'text-blue-600');
}
</script>
