<?php

namespace AppOld\Controllers\Api;

use AppOld\Controllers\ApiController;
use AppOld\Helpers\Validator;
use AppOld\Models\User;
use AppOld\Models\Role;

class UserApiController extends ApiController
{
    /**
     * Get all users (paginated)
     */
    public function index(): void
    {
        if (!$this->requirePermission('users.view')) {
            return;
        }

        $page = (int)($this->getInputValue('page', 1));
        $limit = (int)($this->getInputValue('limit', 10));
        $search = $this->getInputValue('search', '');
        
        // Get users with pagination
        $users = User::paginate($page, $limit, $search);
        
        $this->success($users, 'Users retrieved successfully');
    }

    /**
     * Get single user
     */
    public function show(int $id): void
    {
        if (!$this->requirePermission('users.view')) {
            return;
        }

        $user = User::find($id);
        
        if (!$user) {
            $this->notFound('User not found');
        }

        $this->success($user, 'User retrieved successfully');
    }

    /**
     * Create new user
     */
    public function store(): void
    {
        if (!$this->requirePermission('users.create')) {
            return;
        }

        $input = $this->getInput();
        
        // Validate input
        $validator = new Validator($input);
        $validator->required(['first_name', 'last_name', 'email', 'password'])
                 ->email('email')
                 ->minLength('password', 6)
                 ->minLength('first_name', 2)
                 ->minLength('last_name', 2);

        if ($validator->fails()) {
            $this->validationError($validator->getErrors());
            return;
        }

        // Check if email already exists
        if (User::emailExists($input['email'])) {
            $this->validationError(['email' => 'Email already exists']);
            return;
        }

        try {
            // Create user
            $user = User::create([
                'first_name' => $input['first_name'],
                'middle_name' => $input['middle_name'] ?? '',
                'last_name' => $input['last_name'],
                'email' => $input['email'],
                'password' => password_hash($input['password'], PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Assign roles if provided
            if (!empty($input['roles']) && is_array($input['roles'])) {
                foreach ($input['roles'] as $roleId) {
                    $user->assignRole($roleId);
                }
            }

            $this->success($user, 'User created successfully');
        } catch (\Exception $e) {
            $this->serverError('Error creating user: ' . $e->getMessage());
        }
    }

    /**
     * Update user
     */
    public function update(int $id): void
    {
        if (!$this->requirePermission('users.edit')) {
            return;
        }

        $user = User::find($id);
        
        if (!$user) {
            $this->notFound('User not found');
        }

        $input = $this->getInput();
        
        // Validate input
        $validator = new Validator($input);
        $validator->required(['first_name', 'last_name', 'email'])
                 ->email('email')
                 ->minLength('first_name', 2)
                 ->minLength('last_name', 2);

        if (!empty($input['password'])) {
            $validator->minLength('password', 6);
        }

        if ($validator->fails()) {
            $this->validationError($validator->getErrors());
            return;
        }

        // Check if email already exists (excluding current user)
        if (User::emailExists($input['email'], $id)) {
            $this->validationError(['email' => 'Email already exists']);
            return;
        }

        try {
            // Update user data
            $updateData = [
                'first_name' => $input['first_name'],
                'middle_name' => $input['middle_name'] ?? '',
                'last_name' => $input['last_name'],
                'email' => $input['email'],
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Only update password if provided
            if (!empty($input['password'])) {
                $updateData['password'] = password_hash($input['password'], PASSWORD_DEFAULT);
            }

            $user->update($updateData);

            // Update user roles if provided
            if (isset($input['roles']) && is_array($input['roles'])) {
                $user->syncRoles($input['roles']);
            }

            $this->success($user, 'User updated successfully');
        } catch (\Exception $e) {
            $this->serverError('Error updating user: ' . $e->getMessage());
        }
    }

    /**
     * Delete user
     */
    public function destroy(int $id): void
    {
        if (!$this->requirePermission('users.delete')) {
            return;
        }

        $user = User::find($id);
        
        if (!$user) {
            $this->notFound('User not found');
        }

        // Prevent deleting own account
        if ($user->id == \CoreOld\Session::get('user')['id']) {
            $this->forbidden('You cannot delete your own account');
        }

        try {
            $user->delete();
            $this->success(null, 'User deleted successfully');
        } catch (\Exception $e) {
            $this->serverError('Error deleting user: ' . $e->getMessage());
        }
    }

    /**
     * Get user roles
     */
    public function getRoles(int $id): void
    {
        if (!$this->requirePermission('users.view')) {
            return;
        }

        $user = User::find($id);
        
        if (!$user) {
            $this->notFound('User not found');
        }

        $roles = $user->getRoles();
        $this->success($roles, 'User roles retrieved successfully');
    }

    /**
     * Get available roles for assignment
     */
    public function getAvailableRoles(): void
    {
        if (!$this->requirePermission('users.edit')) {
            return;
        }

        $roles = Role::all();
        $this->success($roles, 'Available roles retrieved successfully');
    }

    /**
     * Bulk assign roles to users
     */
    public function bulkAssignRoles(): void
    {
        if (!$this->requirePermission('users.edit')) {
            return;
        }

        $input = $this->getJsonInput();
        
        if (empty($input['user_ids']) || empty($input['role_ids'])) {
            $this->validationError(['bulk' => 'User IDs and Role IDs are required']);
            return;
        }

        try {
            $successCount = 0;
            $errors = [];

            foreach ($input['user_ids'] as $userId) {
                $user = User::find($userId);
                if ($user) {
                    if ($user->syncRoles($input['role_ids'])) {
                        $successCount++;
                    } else {
                        $errors[] = "Failed to assign roles to user ID {$userId}";
                    }
                } else {
                    $errors[] = "User ID {$userId} not found";
                }
            }

            $this->success([
                'success_count' => $successCount,
                'total_users' => count($input['user_ids']),
                'errors' => $errors
            ], "Successfully assigned roles to {$successCount} users");

        } catch (\Exception $e) {
            $this->serverError('Error in bulk role assignment: ' . $e->getMessage());
        }
    }
}
