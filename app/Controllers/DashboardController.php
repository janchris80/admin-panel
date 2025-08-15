<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;

class DashboardController extends Controller
{
    public function index(): string
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            $this->redirect('/login');
        }

        $user = Session::get('user');

        return $this->view('dashboard.index', [
            'title' => 'Dashboard | Admin Panel',
            'user' => $user
        ]);
    }
}
