<?php

namespace App\Controllers;

use Core\Controller;

class AuthController extends Controller
{
    public function showLoginForm(): string
    {
        return $this->view('auth.login', [
            'title' => 'Login | Admin Panel'
        ]);
    }
}
