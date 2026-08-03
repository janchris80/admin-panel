<?php

namespace AppOld\Controllers;

use AppOld\Models\Permission;
use CoreOld\Controller;
use CoreOld\Session;
use AppOld\Helpers\Notification;
use AppOld\Helpers\PermissionHelper;

class PermissionController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in and has permission
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.view');
        
        $permissions = Permission::all();
        
        return $this->view('permissions.index', [
            'title' => 'Permission Management | Admin Panel',
            'permissions' => $permissions,
            'active' => 'permissions'
        ]);
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.create');
        
        return $this->view('permissions.create', [
            'title' => 'Create Permission | Admin Panel',
            'active' => 'permissions'
        ]);
    }

    public function store(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.create');
        
        // Validate input
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $module = $_POST['module'] ?? 'general';

        if (empty($name) || empty($slug)) {
            Notification::error('Name and slug are required');
            $this->redirect('/permissions/create');
        }

        // Check if slug already exists
        if (Permission::findBySlug($slug)) {
            Notification::error('Permission slug already exists');
            $this->redirect('/permissions/create');
        }

        try {
            // Create permission
            Permission::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'module' => $module,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Permission created successfully');
            $this->redirect('/permissions');
        } catch (\Exception $e) {
            Notification::error('Error creating permission: ' . $e->getMessage());
            $this->redirect('/permissions/create');
        }
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.edit');
        
        $permission = Permission::find($id);
        
        if (!$permission) {
            Notification::error('Permission not found');
            $this->redirect('/permissions');
        }

        return $this->view('permissions.edit', [
            'title' => 'Edit Permission | Admin Panel',
            'permission' => $permission,
            'active' => 'permissions'
        ]);
    }

    public function update(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.edit');
        
        $permission = Permission::find($id);
        
        if (!$permission) {
            Notification::error('Permission not found');
            $this->redirect('/permissions');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $module = $_POST['module'] ?? 'general';

        if (empty($name) || empty($slug)) {
            Notification::error('Name and slug are required');
            $this->redirect("/permissions/{$id}/edit");
        }

        // Check if slug already exists (excluding current permission)
        $existingPermission = Permission::findBySlug($slug);
        if ($existingPermission && $existingPermission->id != $id) {
            Notification::error('Permission slug already exists');
            $this->redirect("/permissions/{$id}/edit");
        }

        try {
            $permission->update([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'module' => $module,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            Notification::success('Permission updated successfully');
            $this->redirect('/permissions');
        } catch (\Exception $e) {
            Notification::error('Error updating permission: ' . $e->getMessage());
            $this->redirect("/permissions/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        PermissionHelper::requirePermission('permissions.delete');
        
        $permission = Permission::find($id);
        
        if (!$permission) {
            Notification::error('Permission not found');
            $this->redirect('/permissions');
        }

        try {
            $permission->delete();
            Notification::success('Permission deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting permission: ' . $e->getMessage());
        }

        $this->redirect('/permissions');
    }
}
