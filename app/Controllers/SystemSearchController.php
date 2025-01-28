<?php

namespace App\Controllers;

use Core\Controller;

class SystemSearchController extends Controller
{
    public function index()
    {
        return $this->view('system-search.index');
    }
}
