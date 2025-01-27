<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;

class DashboardController extends Controller
{

    // Handles GET /login (show login page)
    public function index()
    {
        $users = User::users();

        return $this->view('dashboard.admin', compact('users'));
    }
}
