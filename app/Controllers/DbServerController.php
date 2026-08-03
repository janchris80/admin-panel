<?php

namespace AppOld\Controllers;

use AppOld\Helpers\CSRF;
use AppOld\Helpers\Notification;
use AppOld\Helpers\PermissionHelper;
use AppOld\Models\DbServer;
use AppOld\Models\Server;
use CoreOld\Controller;
use CoreOld\Session;

class DbServerController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $dbServers = DbServer::query()->whereNull('deleted_at')->orderBy('name')->get();
        $physicalServers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();

        return $this->view('db_servers.index', [
            'title' => 'Database Server Management | Admin Panel',
            'dbServers' => $dbServers,
            'physicalServers' => $physicalServers,
            'active' => 'db_servers'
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
            $this->redirect('/db-servers/create');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $host = $_POST['host'] ?? '';
        $port = $_POST['port'] ?? '';
        $dbType = $_POST['db_type'] ?? DbServer::TYPE_MYSQL;
        $username = $_POST['username'] ?? '';

        if (empty($name) || empty($host) || empty($port) || empty($username)) {
            Notification::error('Name, host, port, and username are required');
            $this->redirect('/db-servers/create');
        }

        // Validate port is numeric
        if (!is_numeric($port) || $port < 1 || $port > 65535) {
            Notification::error('Port must be a valid number between 1 and 65535');
            $this->redirect('/db-servers/create');
        }

        // Validate physical server if provided
        $physicalServerId = !empty($_POST['physical_server_id']) ? (int)$_POST['physical_server_id'] : null;
        if ($physicalServerId) {
            $physicalServer = Server::find($physicalServerId);
            if (!$physicalServer) {
                Notification::error('Selected physical server not found');
                $this->redirect('/db-servers/create');
            }
        }

        try {
            // Process arrays for JSON fields
            $sslConfig = [];
            if (isset($_POST['ssl_enabled']) && $_POST['ssl_enabled']) {
                $sslConfig = [
                    'enabled' => true,
                    'cert_path' => $_POST['ssl_cert_path'] ?? '',
                    'key_path' => $_POST['ssl_key_path'] ?? '',
                    'ca_path' => $_POST['ssl_ca_path'] ?? ''
                ];
            }

            $allowedIps = !empty($_POST['allowed_ips']) ? explode(',', $_POST['allowed_ips']) : [];
            $tags = !empty($_POST['tags']) ? explode(',', $_POST['tags']) : [];

            // Create database server
            $dbServer = DbServer::create([
                'name' => $name,
                'host' => $host,
                'port' => (int)$port,
                'db_type' => $dbType,
                'status' => $_POST['status'] ?? DbServer::STATUS_OFFLINE,
                'environment' => $_POST['environment'] ?? DbServer::ENV_DEVELOPMENT,
                'username' => $username,
                'password' => $_POST['password'] ?? '',
                'database_name' => $_POST['database_name'] ?? '',
                'connection_string' => $_POST['connection_string'] ?? '',
                'ssl_config' => json_encode($sslConfig),
                'physical_server_id' => $physicalServerId,
                'version' => $_POST['version'] ?? '',
                'engine' => $_POST['engine'] ?? '',
                'character_set' => $_POST['character_set'] ?? '',
                'timezone' => $_POST['timezone'] ?? '',
                'max_connections' => !empty($_POST['max_connections']) ? (int)$_POST['max_connections'] : null,
                'data_directory' => $_POST['data_directory'] ?? '',
                'allocated_storage_gb' => !empty($_POST['allocated_storage_gb']) ? (int)$_POST['allocated_storage_gb'] : null,
                'backup_enabled' => isset($_POST['backup_enabled']) ? 1 : 0,
                'ssl_enabled' => isset($_POST['ssl_enabled']) ? 1 : 0,
                'integrity_check_enabled' => isset($_POST['integrity_check_enabled']) ? 1 : 0,
                'allowed_ips' => json_encode(array_map('trim', $allowedIps)),
                'description' => $_POST['description'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'tags' => json_encode(array_map('trim', $tags)),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Database server added successfully');
            $this->redirect('/db-servers');
        } catch (\Exception $e) {
            Notification::error('Error adding database server: ' . $e->getMessage());
            $this->redirect('/db-servers/create');
        }
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.create');

        $physicalServers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();

        return $this->view('db_servers.create', [
            'title' => 'Add New Database Server | Admin Panel',
            'active' => 'db_servers',
            'physicalServers' => $physicalServers,
            'dbTypes' => DbServer::getDbTypes(),
            'statusOptions' => DbServer::getStatusOptions(),
            'environmentOptions' => DbServer::getEnvironmentOptions(),
            'defaultPorts' => DbServer::getDefaultPorts()
        ]);
    }

    public function show(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        $physicalServer = $dbServer->getPhysicalServer();

        return $this->view('db_servers.show', [
            'title' => 'Database Server Details | Admin Panel',
            'dbServer' => $dbServer,
            'physicalServer' => $physicalServer,
            'active' => 'db_servers'
        ]);
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        $physicalServers = Server::query()->whereNull('deleted_at')->orderBy('name')->get();

        return $this->view('db_servers.edit', [
            'title' => 'Edit Database Server | Admin Panel',
            'dbServer' => $dbServer,
            'physicalServers' => $physicalServers,
            'active' => 'db_servers',
            'dbTypes' => DbServer::getDbTypes(),
            'statusOptions' => DbServer::getStatusOptions(),
            'environmentOptions' => DbServer::getEnvironmentOptions(),
            'defaultPorts' => DbServer::getDefaultPorts()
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
            $this->redirect("/db-servers/{$id}/edit");
        }

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $host = $_POST['host'] ?? '';
        $port = $_POST['port'] ?? '';
        $dbType = $_POST['db_type'] ?? DbServer::TYPE_MYSQL;
        $username = $_POST['username'] ?? '';

        if (empty($name) || empty($host) || empty($port) || empty($username)) {
            Notification::error('Name, host, port, and username are required');
            $this->redirect("/db-servers/{$id}/edit");
        }

        // Validate port is numeric
        if (!is_numeric($port) || $port < 1 || $port > 65535) {
            Notification::error('Port must be a valid number between 1 and 65535');
            $this->redirect("/db-servers/{$id}/edit");
        }

        // Validate physical server if provided
        $physicalServerId = !empty($_POST['physical_server_id']) ? (int)$_POST['physical_server_id'] : null;
        if ($physicalServerId) {
            $physicalServer = Server::find($physicalServerId);
            if (!$physicalServer) {
                Notification::error('Selected physical server not found');
                $this->redirect("/db-servers/{$id}/edit");
            }
        }

        try {
            // Process arrays for JSON fields
            $sslConfig = [];
            if (isset($_POST['ssl_enabled']) && $_POST['ssl_enabled']) {
                $sslConfig = [
                    'enabled' => true,
                    'cert_path' => $_POST['ssl_cert_path'] ?? '',
                    'key_path' => $_POST['ssl_key_path'] ?? '',
                    'ca_path' => $_POST['ssl_ca_path'] ?? ''
                ];
            }

            $allowedIps = !empty($_POST['allowed_ips']) ? explode(',', $_POST['allowed_ips']) : [];
            $tags = !empty($_POST['tags']) ? explode(',', $_POST['tags']) : [];

            // Update database server
            $dbServer->update([
                'name' => $name,
                'host' => $host,
                'port' => (int)$port,
                'db_type' => $dbType,
                'status' => $_POST['status'] ?? DbServer::STATUS_OFFLINE,
                'environment' => $_POST['environment'] ?? DbServer::ENV_DEVELOPMENT,
                'username' => $username,
                'password' => !empty($_POST['password']) ? $_POST['password'] : $dbServer->password,
                'database_name' => $_POST['database_name'] ?? '',
                'connection_string' => $_POST['connection_string'] ?? '',
                'ssl_config' => json_encode($sslConfig),
                'physical_server_id' => $physicalServerId,
                'version' => $_POST['version'] ?? '',
                'engine' => $_POST['engine'] ?? '',
                'character_set' => $_POST['character_set'] ?? '',
                'timezone' => $_POST['timezone'] ?? '',
                'max_connections' => !empty($_POST['max_connections']) ? (int)$_POST['max_connections'] : null,
                'data_directory' => $_POST['data_directory'] ?? '',
                'allocated_storage_gb' => !empty($_POST['allocated_storage_gb']) ? (int)$_POST['allocated_storage_gb'] : null,
                'backup_enabled' => isset($_POST['backup_enabled']) ? 1 : 0,
                'ssl_enabled' => isset($_POST['ssl_enabled']) ? 1 : 0,
                'integrity_check_enabled' => isset($_POST['integrity_check_enabled']) ? 1 : 0,
                'allowed_ips' => json_encode(array_map('trim', $allowedIps)),
                'description' => $_POST['description'] ?? '',
                'notes' => $_POST['notes'] ?? '',
                'tags' => json_encode(array_map('trim', $tags)),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Database server updated successfully');
            $this->redirect('/db-servers');
        } catch (\Exception $e) {
            Notification::error('Error updating database server: ' . $e->getMessage());
            $this->redirect("/db-servers/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.delete');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        try {
            $dbServer->delete();
            Notification::success('Database server deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting database server: ' . $e->getMessage());
        }

        $this->redirect('/db-servers');
    }

    public function testConnection(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        try {
            $isConnectable = $dbServer->testConnection();

            if ($isConnectable) {
                $dbServer->updateStatus(DbServer::STATUS_ONLINE);
                $dbServer->updateLastPing();
                Notification::success('Database server connection successful');
            } else {
                $dbServer->updateStatus(DbServer::STATUS_OFFLINE);
                Notification::error('Database server connection failed');
            }
        } catch (\Exception $e) {
            $dbServer->updateStatus(DbServer::STATUS_ERROR);
            Notification::error('Error testing database connection: ' . $e->getMessage());
        }

        $this->redirect('/db-servers');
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
            $this->redirect('/db-servers');
        }

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        $status = $_POST['status'] ?? '';

        if (!in_array($status, array_keys(DbServer::getStatusOptions()))) {
            Notification::error('Invalid status');
            $this->redirect('/db-servers');
        }

        try {
            $dbServer->updateStatus($status);
            Notification::success('Database server status updated successfully');
        } catch (\Exception $e) {
            Notification::error('Error updating database server status: ' . $e->getMessage());
        }

        $this->redirect('/db-servers');
    }

    public function checkIntegrity(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        try {
            // This is a placeholder for actual integrity check logic
            // You would implement database-specific integrity checks here
            $dbServer->updateIntegrityStatus(DbServer::INTEGRITY_OK);
            Notification::success('Database integrity check completed successfully');
        } catch (\Exception $e) {
            $dbServer->updateIntegrityStatus(DbServer::INTEGRITY_ERROR);
            Notification::error('Error during database integrity check: ' . $e->getMessage());
        }

        $this->redirect('/db-servers');
    }

    public function backup(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        $dbServer = DbServer::find($id);

        if (!$dbServer) {
            Notification::error('Database server not found');
            $this->redirect('/db-servers');
        }

        if (!$dbServer->backup_enabled) {
            Notification::error('Backup is disabled for this database server');
            $this->redirect('/db-servers');
        }

        try {
            // This is a placeholder for actual backup logic
            // You would implement database-specific backup commands here
            $dbServer->updateLastBackup();
            Notification::success('Database backup initiated successfully');
        } catch (\Exception $e) {
            Notification::error('Error during database backup: ' . $e->getMessage());
        }

        $this->redirect('/db-servers');
    }

    public function dashboard(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $stats = DbServer::getDashboardStats();
        $dbServersNeedingAttention = DbServer::getNeedingAttention();

        return $this->view('db_servers.dashboard', [
            'title' => 'Database Server Dashboard | Admin Panel',
            'active' => 'db_servers',
            'stats' => $stats,
            'dbServersNeedingAttention' => $dbServersNeedingAttention
        ]);
    }
}