<?php

namespace App\Controllers;

use App\Helpers\Helper;
use App\Models\User;
use Core\Controller;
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
                'name' => 'required|min:3|max:50',
                'email' => 'required|email',
                'password' => 'required|min:6',
                'role' => 'required'
            ]);

            // Check if the email is already registered
            $userModel = new User();
            if ($userModel->getUserByEmail($request->input('email'))) {
                throw new Exception('The email is already registered.');
            }

            // Create the user
            $user = $userModel->create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => password_hash($request->input('password'), PASSWORD_DEFAULT),
                'role' => $request->input('role'),
            ]);

            // Store the user in the session
            Session::set('user', [
                'id' => $user['id'],
                'email' => $user['email'],
                'name' => $user['name'],
                'role' => $user['role'],
            ]);

            // Regenerate session ID after login
            Session::regenerate();

            // Redirect to the homepage or a protected route
            $this->redirect('/');
        } catch (Exception $e) {
            // Handle errors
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
