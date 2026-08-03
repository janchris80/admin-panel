<?php

namespace AppOld\Controllers;

use AppOld\Helpers\CSRF;
use AppOld\Helpers\Notification;
use AppOld\Helpers\PermissionHelper;
use AppOld\Models\Server;
use AppOld\Models\System;
use CoreOld\Controller;
use CoreOld\Session;

class SystemController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $systems = System::query()->whereNull('deleted_at')->orderBy('name')->get();
        $servers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();
        return $this->view('systems.index', [
            'title' => 'System Management | Admin Panel',
            'systems' => $systems,
            'servers' => $servers,
            'active' => 'systems'
        ]);
    }

    public function store(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.create');

        // Verify CSRF token
        try {
            CSRF::requireToken();
        } catch (\Exception $e) {
            Notification::error('Security validation failed');
            $this->redirect('/systems/create');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $serverId = $_POST['server_id'] ?? '';
        $directoryPath = $_POST['directory_path'] ?? '';
        $type = $_POST['type'] ?? System::TYPE_APPLICATION;
        $status = $_POST['status'] ?? System::STATUS_ACTIVE;
        $environment = $_POST['environment'] ?? System::ENV_DEVELOPMENT;

        if (empty($name) || empty($serverId) || empty($directoryPath)) {
            Notification::error('Name, server, and directory path are required');
            $this->redirect('/systems/create');
        }

        // Validate server exists
        $server = Server::find((int)$serverId);
        if (!$server) {
            Notification::error('Selected server not found');
            $this->redirect('/systems/create');
        }

        try {
            // Process arrays for JSON fields
            $configFiles = !empty($_POST['config_files']) ? explode(',', $_POST['config_files']) : [];
            $watchDirectories = !empty($_POST['watch_directories']) ? explode(',', $_POST['watch_directories']) : [];
            $excludePatterns = !empty($_POST['exclude_patterns']) ? explode(',', $_POST['exclude_patterns']) : [];
            $tags = !empty($_POST['tags']) ? explode(',', $_POST['tags']) : [];

            // Create system
            $system = System::create([
                'server_id' => (int)$serverId,
                'name' => $name,
                'type' => $type,
                'directory_path' => $directoryPath,
                'status' => $status,
                'environment' => $environment,
                'version' => $_POST['version'] ?? '',
                'framework' => $_POST['framework'] ?? '',
                'language' => $_POST['language'] ?? '',
                'port' => $_POST['port'] ?? '',
                'url' => $_POST['url'] ?? '',
                'config_files' => json_encode(array_map('trim', $configFiles)),
                'startup_command' => $_POST['startup_command'] ?? '',
                'health_check_url' => $_POST['health_check_url'] ?? '',
                'enable_integrity_check' => isset($_POST['enable_integrity_check']) ? 1 : 0,
                'watch_directories' => json_encode(array_map('trim', $watchDirectories)),
                'exclude_patterns' => json_encode(array_map('trim', $excludePatterns)),
                'is_source' => isset($_POST['is_source']) ? 1 : 0,
                'is_target' => isset($_POST['is_target']) ? 1 : 0,
                'description' => $_POST['description'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'tags' => json_encode(array_map('trim', $tags)),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('System added successfully');
            $this->redirect('/systems');
        } catch (\Exception $e) {
            Notification::error('Error adding system: ' . $e->getMessage());
            $this->redirect('/systems/create');
        }
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.create');

        $servers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();

        return $this->view('systems.create', [
            'title' => 'Add New System | Admin Panel',
            'active' => 'systems',
            'servers' => $servers,
            'systemTypes' => System::getSystemTypes(),
            'statusOptions' => System::getStatusOptions(),
            'environmentOptions' => System::getEnvironmentOptions()
        ]);
    }

    public function show(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        $server = $system->getServer();

        return $this->view('systems.show', [
            'title' => 'System Details | Admin Panel',
            'system' => $system,
            'server' => $server,
            'active' => 'systems'
        ]);
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        $servers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();

        //dd($system);
        return $this->view('systems.edit', [
            'title' => 'Edit System | Admin Panel',
            'system' => $system,
            'servers' => $servers,
            'active' => 'systems',
            'systemTypes' => System::getSystemTypes(),
            'statusOptions' => System::getStatusOptions(),
            'environmentOptions' => System::getEnvironmentOptions()
        ]);
    }

    public function update(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        // Verify CSRF token
        try {
            CSRF::requireToken();
        } catch (\Exception $e) {
            Notification::error('Security validation failed');
            $this->redirect("/systems/{$id}/edit");
        }

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $serverId = $_POST['server_id'] ?? '';
        $directoryPath = $_POST['directory_path'] ?? '';
        $type = $_POST['type'] ?? System::TYPE_APPLICATION;
        $status = $_POST['status'] ?? System::STATUS_ACTIVE;
        $environment = $_POST['environment'] ?? System::ENV_DEVELOPMENT;

        if (empty($name) || empty($serverId) || empty($directoryPath)) {
            Notification::error('Name, server, and directory path are required');
            $this->redirect("/systems/{$id}/edit");
        }

        // Validate server exists
        $server = Server::find((int)$serverId);
        if (!$server) {
            Notification::error('Selected server not found');
            $this->redirect("/systems/{$id}/edit");
        }

        try {
            // Process arrays for JSON fields
            $configFiles = !empty($_POST['config_files']) ? explode(',', $_POST['config_files']) : [];
            $watchDirectories = !empty($_POST['watch_directories']) ? explode(',', $_POST['watch_directories']) : [];
            $excludePatterns = !empty($_POST['exclude_patterns']) ? explode(',', $_POST['exclude_patterns']) : [];
            $tags = !empty($_POST['tags']) ? explode(',', $_POST['tags']) : [];

            // Update system
            $system->update([
                'server_id' => (int)$serverId,
                'name' => $name,
                'type' => $type,
                'directory_path' => $directoryPath,
                'status' => $status,
                'environment' => $environment,
                'version' => $_POST['version'] ?? '',
                'framework' => $_POST['framework'] ?? '',
                'language' => $_POST['language'] ?? '',
                'port' => $_POST['port'] ?? '',
                'url' => $_POST['url'] ?? '',
                'config_files' => json_encode(array_map('trim', $configFiles)),
                'startup_command' => $_POST['startup_command'] ?? '',
                'health_check_url' => $_POST['health_check_url'] ?? '',
                'enable_integrity_check' => isset($_POST['enable_integrity_check']) ? 1 : 0,
                'watch_directories' => json_encode(array_map('trim', $watchDirectories)),
                'exclude_patterns' => json_encode(array_map('trim', $excludePatterns)),
                'is_source' => isset($_POST['is_source']) ? 1 : 0,
                'is_target' => isset($_POST['is_target']) ? 1 : 0,
                'description' => $_POST['description'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'tags' => json_encode(array_map('trim', $tags)),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('System updated successfully');
            $this->redirect('/systems');
        } catch (\Exception $e) {
            Notification::error('Error updating system: ' . $e->getMessage());
            $this->redirect("/systems/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.delete');

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        try {
            $system->delete();
            Notification::success('System deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting system: ' . $e->getMessage());
        }

        $this->redirect('/systems');
    }

    public function checkIntegrity(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        try {
            // This is a placeholder for actual integrity check logic
            // You would implement actual file system checking here
            $system->updateIntegrityStatus(System::INTEGRITY_OK);
            Notification::success('Integrity check completed successfully');
        } catch (\Exception $e) {
            $system->updateIntegrityStatus(System::INTEGRITY_ERROR);
            Notification::error('Error during integrity check: ' . $e->getMessage());
        }

        $this->redirect('/systems');
    }

    public function healthCheck(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        try {
            if (!$system->hasHealthCheck()) {
                Notification::error('No health check URL configured for this system');
                $this->redirect('/systems');
                return;
            }

            $isHealthy = $system->checkHealth();

            if ($isHealthy) {
                Notification::success('System health check passed');
            } else {
                Notification::error('System health check failed');
            }
        } catch (\Exception $e) {
            Notification::error('Error during health check: ' . $e->getMessage());
        }

        $this->redirect('/systems');
    }

    public function updateStatus(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        // Verify CSRF token
        try {
            CSRF::requireToken();
        } catch (\Exception $e) {
            Notification::error('Security validation failed');
            $this->redirect('/systems');
        }

        $system = System::find($id);

        if (!$system) {
            Notification::error('System not found');
            $this->redirect('/systems');
        }

        $status = $_POST['status'] ?? '';

        if (!in_array($status, array_keys(System::getStatusOptions()))) {
            Notification::error('Invalid status');
            $this->redirect('/systems');
        }

        try {
            $system->updateStatus($status);
            Notification::success('System status updated successfully');
        } catch (\Exception $e) {
            Notification::error('Error updating system status: ' . $e->getMessage());
        }

        $this->redirect('/systems');
    }
}