<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\ErrorHandler;
use Core\Request;
use Exception;

class AuthController extends Controller
{
    /**
     * Show the login form (GET /login).
     */
    public function showLoginForm()
    {
        // Typically you would return a view file like "auth/login"
        // E.g., if you have a view() helper:
        return $this->view('auth.login');
    }

    public function showRegistrationForm()
    {
        return $this->view('auth.register');
    }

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
            $request->sessionPut('user', $user);

            // Redirect to the homepage
            $this->redirect('/');
        } catch (Exception $e) {
            // Use ErrorHandler to dynamically format errors
            $errors = ErrorHandler::format($e->getMessage());

            return $this->view('auth.register', compact('errors'));
        }
    }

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

            // Store the user in the session
            unset($user['password']);
            $request->sessionPut('user', $user);

            // Redirect to the dashboard
            $this->redirect('/dashboard');
        } catch (Exception $e) {
            // Use ErrorHandler to dynamically format errors
            $errors = ErrorHandler::format($e->getMessage());

            return $this->view('auth.login', compact('errors'));
        }
    }

    /**
     * Log the user out (GET or POST /logout).
     */
    public function logout()
    {
        // Destroy the session or remove user info
        session_destroy();

        $this->redirect('/');
    }
}
