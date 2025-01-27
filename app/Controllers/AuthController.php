<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Request;

class AuthController extends Controller
{
    public function __construct()
    {

    }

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
        // Retrieve form inputs
        $email = $request->input('email');
        $password = $request->input('password');
        $name = $request->input('name');
        $role = $request->input('role');

        if (!$role) {
            return $this->view('auth.register', [
                'error' => 'Role is required.'
            ]);
        }

        if (!$name) {
            return $this->view('auth.register', [
                'error' => 'Name is required.'
            ]);
        }

        if (!$email) {
            return $this->view('auth.register', [
                'error' => 'Email is required.'
            ]);
        }

        $userModel = new User();
        $user = $userModel->create([
            'name' => $name,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'email' => $email,
            'role' => $role,
        ]);

        $request->sessionPut('user', $user);

        $this->redirect('/');
    }

    /**
     * Handle an incoming login request (POST /login).
     */
    public function login(Request $request)
    {
        // Retrieve form inputs
        $email = $request->input('email');
        $password = $request->input('password');

        // Validate form data (simple example)
        if (empty($email) || empty($password)) {
            // Return the login form with an error
            return $this->view('auth.login', [
                'error' => 'Please fill out all fields.'
            ]);
        }

        $userModel = new User();
        $user = $userModel->getUserByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $request->sessionPut('user', $user);

            $this->redirect('dashboard');
        }

        // If credentials are invalid
        return $this->view('auth.login', [
            'error' => 'Invalid credentials.'
        ]);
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
