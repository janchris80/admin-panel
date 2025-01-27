<?php

namespace App\Controllers;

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

        // Example: Check the database for matching user
        // In a real app, you'd query your User model here.
        // For demo, assume the correct email/pass is test@example.com / password
        if ($email === 'test@example.com' && $password === 'secret') {
            // Typically you’d store just the user ID or unique identifier
            $_SESSION['user'] = [
                'email' => $email,
                'role' => 'admin' // or something from database
            ];

            // Redirect to a protected page or dashboard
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
