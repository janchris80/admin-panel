<?php

namespace App\Controllers;

use Core\Controller;

class PermissionController extends Controller
{
    public function index()
    {
        return $this->view('permission.index');
    }
}

