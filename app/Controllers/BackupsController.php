<?php

namespace App\Controllers;

use Core\Controller;

class BackupsController extends Controller
{
    public function index()
    {
        return $this->view('backup.index');
    }
}
