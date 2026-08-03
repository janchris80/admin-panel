<?php

namespace AppOld\Controllers;

use CoreOld\Controller;
use CoreOld\Session;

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
