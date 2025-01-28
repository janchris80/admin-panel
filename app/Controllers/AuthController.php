<?php

namespace App\Controllers;

use App\Helpers\Helper;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Core\Controller;
use Core\CSRFException;
use Core\ErrorHandler;
use Core\Request;
use Core\Session;
use Exception;

// Add this for session management

class AuthController extends Controller
{
    /**
     * Show the login form (GET /login).
     */
    public function showLoginForm()
    {
        return $this->view('auth.login');
    }

    /**
     * Show the registration form (GET /register).
     */
    public function showRegistrationForm()
    {
        return $this->view('auth.register');
    }

    /**
     * Register a new user (POST /register).
     */
    public function register(Request $request)
    {
        try {
            // Validate form inputs
            $request->validate([
                'first_name' => 'required|min:3|max:50',
                'middle_name' => 'nullable|max:50',
                'last_name' => 'required|min:3|max:50',
                'email' => 'required|email',
                'password' => 'required|min:6',
                'confirm_password' => 'required|same:password', // Confirm password must match password
                'role' => 'required|in:admin,user', // Ensure role is valid
            ]);

            // Check if the email is already registered
            $userModel = new User();
            if ($userModel->getUserByEmail($request->input('email'))) {
                throw new Exception('The email is already registered.');
            }

            // Create the user
            $userId = $userModel->create([
                'first_name' => $request->input('first_name'),
                'middle_name' => $request->input('middle_name'),
                'last_name' => $request->input('last_name'),
                'email' => $request->input('email'),
                'password' => password_hash($request->input('password'), PASSWORD_DEFAULT),
            ]);

            $user = $userModel->find($userId);

            // Get the role
            $role = $request->input('role');

            // Assign the role to the user (insert into user_roles)
            $roleModel = new Role();
            $roleData = $roleModel->getRoleByName($role); // Fetch role by name
            if ($roleData) {
                // Insert into user_roles table
                $userRoleModel = new UserRole();
                $userRoleModel->create([
                    'user_id' => $user['id'],
                    'role_id' => $roleData['id']
                ]);
            } else {
                throw new Exception('Invalid role selected.');
            }

            // Store the user in the session
            Session::set('user', [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'role' => $role,
            ]);

            // Regenerate session ID after login
            Session::regenerate();

            // Redirect to the homepage or a protected route
            $this->redirect('/');
        } catch (CSRFException $e) {
            // Handle CSRF error and show a message
            $errors = ErrorHandler::format($e->getMessage());
            return $this->view('auth.register', compact('errors'));
        } catch (Exception $e) {
            // Handle other errors (e.g., validation, database errors, etc.)
            $errors = ErrorHandler::format($e->getMessage());
            return $this->view('auth.register', compact('errors'));
        }
    }

    /**
     * Login the user (POST /login).
     */
    public function login(Request $request)
    {
        try {
            // Validate form inputs
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6'
            ]);

            // Find the user by email
            $userModel = new User();
            $user = $userModel->getUserByEmail($request->input('email'));

            // Verify credentials
            if (!$user || !password_verify($request->input('password'), $user['password'])) {
                throw new Exception('Invalid credentials.');
            }

            // Store user data in session (excluding the password)
            Session::set('user', [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'role' => $user['role'],
            ]);

            // Handle "Remember Me" functionality
            if ($request->has('remember')) {
                // Generate a unique token for "Remember Me"
                $rememberToken = bin2hex(random_bytes(64));  // 64 bytes = 128 chars
                // Store the token in the database (associated with the user)
                $userModel->setRememberToken($user['id'], $rememberToken);

                // Set the token in a cookie (expires in 30 days)
                setcookie('remember_token', $rememberToken, time() + 60 * 60 * 24 * 30, '/');
            }

            // Regenerate session ID after login
            Session::regenerate();

            // Redirect to the dashboard or default route
            $this->redirect(Helper::$defaultHome);
        } catch (Exception $e) {
            // Handle errors
            $errors = ErrorHandler::format($e->getMessage());
            return $this->view('auth.login', compact('errors'));
        }
    }

    /**
     * Log the user out (GET or POST /logout).
     */
    public function logout()
    {
        // Destroy user session data
        Session::forget('user');

        // Optionally, regenerate session ID to destroy old session
        Session::regenerate();

        // Redirect to the homepage or login page
        $this->redirect('/');
    }

    public function autoLogin(Request $request)
    {
        if (isset($_COOKIE['remember_token'])) {
            // Get the remember token from the cookie
            $token = $_COOKIE['remember_token'];

            // Retrieve the user associated with the token from the database
            $userModel = new User();
            $user = $userModel->getUserByRememberToken($token);

            if ($user) {
                // Store user data in session (excluding the password)
                Session::set('user', [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $user['name'],
                    'role' => $user['role'],
                ]);

                // Regenerate session ID after auto-login
                Session::regenerate();

                // Redirect to the dashboard or default route
                $this->redirect(Helper::$defaultHome);
            }
        }
    }
}
