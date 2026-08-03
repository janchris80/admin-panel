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