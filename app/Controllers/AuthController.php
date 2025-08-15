<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Session;
use Exception;

class AuthController extends Controller
{
    public function showLoginForm(): string
    {
        return $this->view('auth.login', [
            'title' => 'Login | Admin Panel'
        ]);
    }

    public function login(): mixed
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

        try {
            // Try to authenticate user
            $user = User::authenticate($email, $password);
            
            if ($user) {
                // Set session
                Session::set('user', [
                    'id' => $user->id,
                    'email' => $user->email,
                    'name' => $user->getFullName(),
                    'role' => $user->role
                ]);

                // Redirect to dashboard (this will exit the script)
                $this->redirect('/dashboard');
            } else {
                // Login failed
                return $this->view('auth.login', [
                    'title' => 'Login | Admin Panel',
                    'error' => 'Invalid email or password'
                ]);
            }
        } catch (Exception $e) {
            // Database error
            return $this->view('auth.login', [
                'title' => 'Login | Admin Panel',
                'error' => 'Database error: ' . $e->getMessage()
            ]);
        }
    }

    public function logout(): void
    {
        // Clear session
        Session::destroy();
        
        // Redirect to login (this will exit the script)
        $this->redirect('/login');
    }
}
