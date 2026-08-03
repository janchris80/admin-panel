<?php

namespace AppOld\Controllers;

use AppOld\Models\User;
use CoreOld\Controller;
use CoreOld\Session;
use Exception;

class AuthController extends Controller
{
    public function showLoginForm(): string
    {
        // Check if user is logged in
        if (Session::has('user')) {
            $this->redirect('/');
        }
        
        return $this->view('auth.login', [
            'title' => 'Login | Admin Panel',
            'layout' => 'layouts/login'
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
                'error' => 'Please fill in all fields',
                'layout' => 'login'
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
                    'error' => 'Invalid email or password',
                    'layout' => 'login'
                ]);
            }
        } catch (Exception $e) {
            // Database error
            return $this->view('auth.login', [
                'title' => 'Login | Admin Panel',
                'error' => 'Database error: ' . $e->getMessage(),
                'layout' => 'login'
            ]);
        }
    }

    public function showRegisterForm(): string
    {
        return $this->view('auth.register', [
            'title' => 'Register | Admin Panel',
            'layout' => 'login'
        ]);
    }

    public function register(): mixed
    {
        // Get form data
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        $terms = isset($_POST['terms']);

        // Validation
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($passwordConfirm)) {
            return $this->view('auth.register', [
                'title' => 'Register | Admin Panel',
                'error' => 'Please fill in all fields',
                'layout' => 'login'
            ]);
        }

        if ($password !== $passwordConfirm) {
            return $this->view('auth.register', [
                'title' => 'Register | Admin Panel',
                'error' => 'Passwords do not match',
                'layout' => 'login'
            ]);
        }

        if (strlen($password) < 6) {
            return $this->view('auth.register', [
                'title' => 'Register | Admin Panel',
                'error' => 'Password must be at least 6 characters long',
                'layout' => 'login'
            ]);
        }

        if (!$terms) {
            return $this->view('auth.register', [
                'title' => 'Register | Admin Panel',
                'error' => 'Please agree to the Terms and Conditions',
                'layout' => 'login'
            ]);
        }

        try {
            // Check if email already exists
            if (User::emailExists($email)) {
                return $this->view('auth.register', [
                    'title' => 'Register | Admin Panel',
                    'error' => 'Email already exists',
                    'layout' => 'login'
                ]);
            }

            // Create user
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if ($user) {
                // Redirect to login with success message
                Session::set('notification', [
                    'message' => 'Account created successfully! Please log in.',
                    'type' => 'success'
                ]);
                $this->redirect('/login');
            } else {
                return $this->view('auth.register', [
                    'title' => 'Register | Admin Panel',
                    'error' => 'Failed to create account',
                    'layout' => 'login'
                ]);
            }
        } catch (Exception $e) {
            return $this->view('auth.register', [
                'title' => 'Register | Admin Panel',
                'error' => 'Database error: ' . $e->getMessage(),
                'layout' => 'login'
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
