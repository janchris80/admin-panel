<?php

namespace App\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Core\Controller;
use Core\Session;
use App\Helpers\Notification;
use App\Helpers\RBAC;

class RoleController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in and has permission
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.view');
        
        $roles = Role::all();
        
        return $this->view('roles.index', [
            'title' => 'Role Management | Admin Panel',
            'roles' => $roles,
            'active' => 'roles'
        ]);
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.create');
        
        $permissions = Permission::all();
        $modules = Permission::getModules();
        
        return $this->view('roles.create', [
            'title' => 'Create Role | Admin Panel',
            'permissions' => $permissions,
            'modules' => $modules,
            'active' => 'roles'
        ]);
    }

    public function store(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.create');
        
        // Validate input
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $isSystem = isset($_POST['is_system']) ? 1 : 0;
        $permissions = $_POST['permissions'] ?? [];

        if (empty($name) || empty($slug)) {
            Notification::error('Name and slug are required');
            $this->redirect('/roles/create');
        }

        // Check if slug already exists
        if (Role::findBySlug($slug)) {
            Notification::error('Role slug already exists');
            $this->redirect('/roles/create');
        }

        try {
            // Create role
            $role = Role::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'is_system' => $isSystem,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Assign permissions
            if (!empty($permissions)) {
                foreach ($permissions as $permissionId) {
                    $role->assignPermission((int)$permissionId);
                }
            }

            Notification::success('Role created successfully');
            $this->redirect('/roles');
        } catch (\Exception $e) {
            Notification::error('Error creating role: ' . $e->getMessage());
            $this->redirect('/roles/create');
        }
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.edit');
        
        $role = Role::find($id);
        
        if (!$role) {
            Notification::error('Role not found');
            $this->redirect('/roles');
        }

        $permissions = Permission::all();
        $modules = Permission::getModules();
        $rolePermissions = $role->getPermissions();
        $rolePermissionIds = array_column($rolePermissions, 'id');

        return $this->view('roles.edit', [
            'title' => 'Edit Role | Admin Panel',
            'role' => $role,
            'permissions' => $permissions,
            'modules' => $modules,
            'rolePermissions' => $rolePermissions,
            'rolePermissionIds' => $rolePermissionIds,
            'active' => 'roles'
        ]);
    }

    public function update(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.edit');
        
        $role = Role::find($id);
        
        if (!$role) {
            Notification::error('Role not found');
            $this->redirect('/roles');
        }

        // Validate input
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        $description = $_POST['description'] ?? '';
        $isSystem = isset($_POST['is_system']) ? 1 : 0;
        $permissions = $_POST['permissions'] ?? [];

        if (empty($name) || empty($slug)) {
            Notification::error('Name and slug are required');
            $this->redirect("/roles/{$id}/edit");
        }

        // Check if slug already exists (excluding current role)
        $existingRole = Role::findBySlug($slug);
        if ($existingRole && $existingRole->id != $id) {
            Notification::error('Role slug already exists');
            $this->redirect("/roles/{$id}/edit");
        }

        try {
            // Update role
            $role->update([
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'is_system' => $isSystem,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Update permissions
            $role->syncPermissions($permissions);

            Notification::success('Role updated successfully');
            $this->redirect('/roles');
        } catch (\Exception $e) {
            Notification::error('Error updating role: ' . $e->getMessage());
            $this->redirect("/roles/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.delete');
        
        $role = Role::find($id);
        
        if (!$role) {
            Notification::error('Role not found');
            $this->redirect('/roles');
        }

        // Prevent deletion of system roles
        if ($role->is_system) {
            Notification::error('Cannot delete system roles');
            $this->redirect('/roles');
        }

        try {
            $role->delete();
            Notification::success('Role deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting role: ' . $e->getMessage());
        }

        $this->redirect('/roles');
    }

    public function show(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('roles.view');
        
        $role = Role::find($id);
        
        if (!$role) {
            Notification::error('Role not found');
            $this->redirect('/roles');
        }

        $permissions = $role->getPermissions();
        $users = $role->getUsers();

        return $this->view('roles.show', [
            'title' => 'Role Details | Admin Panel',
            'role' => $role,
            'permissions' => $permissions,
            'users' => $users,
            'active' => 'roles'
        ]);
    }
}
