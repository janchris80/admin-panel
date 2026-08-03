<?php

namespace AppOld\Controllers;

use AppOld\Helpers\CSRF;
use AppOld\Helpers\Notification;
use AppOld\Helpers\PermissionHelper;
use AppOld\Models\Server;
use CoreOld\Controller;
use CoreOld\Session;

class ServerController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $servers = Server::all();

        return $this->view('servers.index', [
            'title' => 'Server Management | Admin Panel',
            'servers' => $servers,
            'active' => 'servers'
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
            $this->redirect('/servers/create');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $host = $_POST['host'] ?? '';
        $serverType = $_POST['server_type'] ?? 'remote';
        $status = $_POST['status'] ?? 'offline';
        $environment = $_POST['environment'] ?? 'development';
        $username = $_POST['username'] ?? '';
        $port = $_POST['port'] ?? 22;

        if (empty($name) || empty($host) || empty($username)) {
            Notification::error('Name, host, and username are required');
            $this->redirect('/servers/create');
        }

        try {
            // Create server
            $server = Server::create([
                'name' => $name,
                'host' => $host,
                'server_type' => $serverType,
                'status' => $status,
                'environment' => $environment,
                'os_type' => $_POST['os_type'] ?? '',
                'os_version' => $_POST['os_version'] ?? '',
                'cpu_cores' => !empty($_POST['cpu_cores']) ? (int)$_POST['cpu_cores'] : null,
                'ram_gb' => !empty($_POST['ram_gb']) ? (int)$_POST['ram_gb'] : null,
                'disk_gb' => !empty($_POST['disk_gb']) ? (int)$_POST['disk_gb'] : null,
                'username' => $username,
                'password' => $_POST['password'] ?? '',
                'private_key' => $_POST['private_key'] ?? '',
                'port' => (int)$port,
                'description' => $_POST['description'] ?? '',
                'location' => $_POST['location'] ?? '',
                'tags' => !empty($_POST['tags']) ? json_encode(explode(',', $_POST['tags'])) : '[]',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Server added successfully');
            $this->redirect('/servers');
        } catch (\Exception $e) {
            Notification::error('Error adding server: ' . $e->getMessage());
            $this->redirect('/servers/create');
        }
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.create');

        return $this->view('servers.create', [
            'title' => 'Add New Server | Admin Panel',
            'active' => 'servers',
            'serverTypes' => Server::getServerTypes(),
            'statusOptions' => Server::getStatusOptions(),
            'environmentOptions' => Server::getEnvironmentOptions()
        ]);
    }

    public function show(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        return $this->view('servers.show', [
            'title' => 'Server Details | Admin Panel',
            'server' => $server,
            'active' => 'servers'
        ]);
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.edit');

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        return $this->view('servers.edit', [
            'title' => 'Edit Server | Admin Panel',
            'server' => $server,
            'active' => 'servers',
            'serverTypes' => Server::getServerTypes(),
            'statusOptions' => Server::getStatusOptions(),
            'environmentOptions' => Server::getEnvironmentOptions()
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
            $this->redirect("/servers/{$id}/edit");
        }

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $host = $_POST['host'] ?? '';
        $serverType = $_POST['server_type'] ?? 'remote';
        $status = $_POST['status'] ?? 'offline';
        $environment = $_POST['environment'] ?? 'development';
        $username = $_POST['username'] ?? '';
        $port = $_POST['port'] ?? 22;

        if (empty($name) || empty($host) || empty($username)) {
            Notification::error('Name, host, and username are required');
            $this->redirect("/servers/{$id}/edit");
        }

        try {
            // Update server
            $server->update([
                'name' => $name,
                'host' => $host,
                'server_type' => $serverType,
                'status' => $status,
                'environment' => $environment,
                'os_type' => $_POST['os_type'] ?? '',
                'os_version' => $_POST['os_version'] ?? '',
                'cpu_cores' => !empty($_POST['cpu_cores']) ? (int)$_POST['cpu_cores'] : null,
                'ram_gb' => !empty($_POST['ram_gb']) ? (int)$_POST['ram_gb'] : null,
                'disk_gb' => !empty($_POST['disk_gb']) ? (int)$_POST['disk_gb'] : null,
                'username' => $username,
                'password' => $_POST['password'] ?? '',
                'private_key' => $_POST['private_key'] ?? '',
                'port' => (int)$port,
                'description' => $_POST['description'] ?? '',
                'location' => $_POST['location'] ?? '',
                'tags' => !empty($_POST['tags']) ? json_encode(explode(',', $_POST['tags'])) : '[]',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Server updated successfully');
            $this->redirect('/servers');
        } catch (\Exception $e) {
            Notification::error('Error updating server: ' . $e->getMessage());
            $this->redirect("/servers/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.delete');

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        try {
            $server->delete();
            Notification::success('Server deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting server: ' . $e->getMessage());
        }

        $this->redirect('/servers');
    }

    public function ping(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        try {
            $isAccessible = $server->isAccessible();

            if ($isAccessible) {
                $server->updateStatus(Server::STATUS_ONLINE);
                $server->updateLastPing();
                Notification::success('Server is online');
            } else {
                $server->updateStatus(Server::STATUS_OFFLINE);
                Notification::error('Server is offline');
            }
        } catch (\Exception $e) {
            Notification::error('Error pinging server: ' . $e->getMessage());
        }

        $this->redirect('/servers');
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
            $this->redirect('/servers');
        }

        $server = Server::find($id);

        if (!$server) {
            Notification::error('Server not found');
            $this->redirect('/servers');
        }

        $status = $_POST['status'] ?? '';

        if (!in_array($status, array_keys(Server::getStatusOptions()))) {
            Notification::error('Invalid status');
            $this->redirect('/servers');
        }

        try {
            $server->updateStatus($status);
            Notification::success('Server status updated successfully');
        } catch (\Exception $e) {
            Notification::error('Error updating server status: ' . $e->getMessage());
        }

        $this->redirect('/servers');
    }

    public function dashboard(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('servers.view');

        $stats = Server::getDashboardStats();
        $serversNeedingAttention = Server::getNeedingAttention();

        return $this->view('servers.dashboard', [
            'title' => 'Server Dashboard | Admin Panel',
            'active' => 'servers',
            'stats' => $stats,
            'serversNeedingAttention' => $serversNeedingAttention
        ]);
    }
}
