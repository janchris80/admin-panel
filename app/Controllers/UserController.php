<?php

namespace AppOld\Controllers;

use AppOld\Models\User;
use AppOld\Models\Role;
use CoreOld\Controller;
use CoreOld\Session;
use AppOld\Helpers\Notification;
use AppOld\Helpers\PermissionHelper;
use AppOld\Helpers\CSRF;

class UserController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('users.view');

        $users = User::all();
        
        return $this->view('users.index', [
            'title' => 'User Management | Admin Panel',
            'users' => $users,
            'active' => 'users'
        ]);
    }

    public function create(): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('users.create');

        // Get all available roles for the form
        $roles = Role::all();
        
        return $this->view('users.create', [
            'title' => 'Create User | Admin Panel',
            'active' => 'users',
            'roles' => $roles
        ]);
    }

    public function store(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('users.create');

        // Verify CSRF token
        try {
            CSRF::requireToken();
        } catch (\Exception $e) {
            Notification::error('Security validation failed');
            $this->redirect('/users/create');
        }

        // Validate input
        $firstName = $_POST['first_name'] ?? '';
        $middleName = $_POST['middle_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $roles = $_POST['roles'] ?? [];

        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            Notification::error('First name, last name, email, and password are required');
            $this->redirect('/users/create');
        }

        // Check if email already exists
        if (User::emailExists($email)) {
            Notification::error('Email already exists');
            $this->redirect('/users/create');
        }

        try {
            // Create user
            $user = User::create([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Assign roles if provided
            if (!empty($roles) && is_array($roles)) {
                foreach ($roles as $roleId) {
                    $user->assignRole($roleId);
                }
            }

            Notification::success('User created successfully');
            $this->redirect('/users');
        } catch (\Exception $e) {
            Notification::error('Error creating user: ' . $e->getMessage());
            $this->redirect('/users/create');
        }
    }

    public function edit(int $id): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        // Check permission
        PermissionHelper::requirePermission('users.edit');

        $user = User::find($id);
        
        if (!$user) {
            Notification::error('User not found');
            $this->redirect('/users');
        }

        // Get all available roles for the form
        $roles = Role::all();
        
        return $this->view('users.edit', [
            'title' => 'Edit User | Admin Panel',
            'user' => $user,
            'active' => 'users',
            'roles' => $roles
        ]);
    }

    public function update(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        $user = User::find($id);
        
        if (!$user) {
            Notification::error('User not found');
            $this->redirect('/users');
        }

        // Verify CSRF token
        try {
            CSRF::requireToken();
        } catch (\Exception $e) {
            Notification::error('Security validation failed');
            $this->redirect("/users/{$id}/edit");
        }

        // Validate input
        $firstName = $_POST['first_name'] ?? '';
        $middleName = $_POST['middle_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $roles = $_POST['roles'] ?? [];
        $password = $_POST['password'] ?? '';

        if (empty($firstName) || empty($lastName) || empty($email)) {
            Notification::error('Name and email are required');
            $this->redirect("/users/{$id}/edit");
        }

        // Check if email already exists (excluding current user)
        if (User::emailExists($email, $id)) {
            Notification::error('Email already exists');
            $this->redirect("/users/{$id}/edit");
        }

        try {
            $updateData = [
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'email' => $email,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Only update password if provided
            if (!empty($password)) {
                $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $user->update($updateData);

            // Update user roles
            if (is_array($roles)) {
                $user->syncRoles($roles);
            }

            Notification::success('User updated successfully');
            $this->redirect('/users');
        } catch (\Exception $e) {
            Notification::error('Error updating user: ' . $e->getMessage());
            $this->redirect("/users/{$id}/edit");
        }
    }

    public function delete(int $id): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        $user = User::find($id);
        
        if (!$user) {
            Notification::error('User not found');
            $this->redirect('/users');
        }

        // Prevent deleting own account
        if ($user->id == Session::get('user')['id']) {
            Notification::error('You cannot delete your own account');
            $this->redirect('/users');
        }

        try {
            $user->delete();
            Notification::success('User deleted successfully');
        } catch (\Exception $e) {
            Notification::error('Error deleting user: ' . $e->getMessage());
        }

        $this->redirect('/users');
    }
}
