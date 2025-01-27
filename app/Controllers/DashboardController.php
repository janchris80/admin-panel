<?php

namespace App\Controllers;

use App\Models\User;
use Core\Controller;
use Core\Model;

class DashboardController extends Controller
{

    // Handles GET /login (show login page)
    public function index()
    {
        Model::setDatabase('');
        $users = User::get();

        dd($users);

        return $this->view('dashboard.admin', compact('users'));
    }
}
