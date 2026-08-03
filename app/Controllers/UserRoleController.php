<?php

namespace AppOld\Controllers;

use AppOld\Models\User;
use AppOld\Models\Role;
//use AppOld\Models\UserRole;
use CoreOld\Controller;
use CoreOld\Session;
use AppOld\Helpers\Notification;
use AppOld\Helpers\RBAC;

class UserRoleController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in and has permission
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.view');
        
        $users = User::all();
        $roles = Role::all();
        
        return $this->view('user_role.index', [
            'title' => 'User-Role Management | Admin Panel',
            'users' => $users,
            'roles' => $roles,
            'active' => 'user_role'
        ]);
    }

    public function show(int $userId): string
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.view');
        
        $user = User::find($userId);
        
        if (!$user) {
            Notification::error('User not found');
            $this->redirect('/user-role');
        }
        
        $userRoles = $user->getRoles();
        $availableRoles = Role::all();
        
        // Filter out roles the user already has
        $userRoleIds = array_column($userRoles, 'id');
        $availableRoles = array_filter($availableRoles, function($role) use ($userRoleIds) {
            return !in_array($role->id, $userRoleIds);
        });
        
        return $this->view('user_role.show', [
            'title' => 'User Roles: ' . $user->getName() . ' | Admin Panel',
            'user' => $user,
            'userRoles' => $userRoles,
            'availableRoles' => $availableRoles,
            'active' => 'user_role'
        ]);
    }

    public function assignRole(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.edit');
        
        $userId = $_POST['user_id'] ?? null;
        $roleId = $_POST['role_id'] ?? null;
        
        if (!$userId || !$roleId) {
            Notification::error('User ID and Role ID are required');
            $this->redirect('/user-role');
        }
        
        try {
            $user = User::find($userId);
            $role = Role::find($roleId);
            
            if (!$user || !$role) {
                Notification::error('User or Role not found');
                $this->redirect('/user-role');
            }
            
            // Check if user already has this role
            if ($user->hasRoleById($role->id)) {
                Notification::error('User already has this role');
                $this->redirect("/user-role/{$userId}");
            }
            
            // Assign role to user
            $user->assignRole($role->id);
            
            Notification::success("Role '{$role->name}' assigned to '{$user->getName()}' successfully");
            $this->redirect("/user-role/{$userId}");
            
        } catch (\Exception $e) {
            Notification::error('Error assigning role: ' . $e->getMessage());
            $this->redirect("/user-role/{$userId}");
        }
    }

    public function removeRole(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.edit');
        
        $userId = $_POST['user_id'] ?? null;
        $roleId = $_POST['role_id'] ?? null;
        
        if (!$userId || !$roleId) {
            Notification::error('User ID and Role ID are required');
            $this->redirect('/user-role');
        }
        
        try {
            $user = User::find($userId);
            $role = Role::find($roleId);
            
            if (!$user || !$role) {
                Notification::error('User or Role not found');
                $this->redirect('/user-role');
            }
            
            // Check if user has this role
            if (!$user->hasRoleById($role->id)) {
                Notification::error('User does not have this role');
                $this->redirect("/user-role/{$userId}");
            }
            
            // Prevent removing the last role from a user
            if (count($user->getRoles()) <= 1) {
                Notification::error('Cannot remove the last role from a user');
                $this->redirect("/user-role/{$userId}");
            }
            
            // Remove role from user
            $user->removeRole($role->id);
            
            Notification::success("Role '{$role->name}' removed from '{$user->getName()}' successfully");
            $this->redirect("/user-role/{$userId}");
            
        } catch (\Exception $e) {
            Notification::error('Error removing role: ' . $e->getMessage());
            $this->redirect("/user-role/{$userId}");
        }
    }

    public function bulkAssign(): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.edit');
        
        $userIds = $_POST['user_ids'] ?? [];
        $roleId = $_POST['role_id'] ?? null;
        
        if (empty($userIds) || !$roleId) {
            Notification::error('Please select users and a role');
            $this->redirect('/user-role');
        }
        
        try {
            $role = Role::find($roleId);
            
            if (!$role) {
                Notification::error('Role not found');
                $this->redirect('/user-role');
            }
            
            $successCount = 0;
            $alreadyAssignedCount = 0;
            
            foreach ($userIds as $userId) {
                $user = User::find($userId);
                
                if ($user && !$user->hasRole($role->id)) {
                    $user->assignRole($role->id);
                    $successCount++;
                } else {
                    $alreadyAssignedCount++;
                }
            }
            
            $message = "Successfully assigned role '{$role->name}' to {$successCount} users";
            if ($alreadyAssignedCount > 0) {
                $message .= " ({$alreadyAssignedCount} already had this role)";
            }
            
            Notification::success($message);
            $this->redirect('/user-role');
            
        } catch (\Exception $e) {
            Notification::error('Error in bulk assignment: ' . $e->getMessage());
            $this->redirect('/user-role');
        }
    }

    public function syncRoles(int $userId): void
    {
        if (!Session::has('user')) {
            $this->redirect('/login');
        }
        
        RBAC::requirePermission('users.edit');
        
        $user = User::find($userId);
        
        if (!$user) {
            Notification::error('User not found');
            $this->redirect('/user-role');
        }
        
        $roleIds = $_POST['roles'] ?? [];
        
        try {
            // Sync user roles (replace all existing roles with new selection)
            $user->syncRoles($roleIds);
            
            Notification::success("Roles updated successfully for '{$user->getName()}'");
            $this->redirect("/user-role/{$userId}");
            
        } catch (\Exception $e) {
            Notification::error('Error updating roles: ' . $e->getMessage());
            $this->redirect("/user-role/{$userId}");
        }
    }
}
