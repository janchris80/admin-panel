<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;

class AuthController extends Controller
{
    public function showLoginForm(): string
    {
        return $this->view('auth.login', [
            'title' => 'Login | Admin Panel'
        ]);
    }

    public function login(): string
    {
        // Get form data
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Simple validation
        if (empty($email) || empty($password)) {
            return $this->view('auth.login', [
                'title' => 'Login | Admin Panel',
                'error' => 'Please fill in all fields'
            ]);
        }

        // For now, let's do a simple demo login
        // In a real app, you'd check against database
        if ($email === 'admin@example.com' && $password === 'password') {
            // Set session
            Session::set('user', [
                'id' => 1,
                'email' => $email,
                'name' => 'Admin User',
                'role' => 'admin'
            ]);

            // Redirect to dashboard
            $this->redirect('/dashboard');
        }

        // Login failed
        return $this->view('auth.login', [
            'title' => 'Login | Admin Panel',
            'error' => 'Invalid email or password'
        ]);
    }

    public function logout(): void
    {
        // Clear session
        Session::destroy();
        
        // Redirect to login
        $this->redirect('/login');
    }
}
