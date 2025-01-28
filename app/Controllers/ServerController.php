<?php

namespace App\Controllers;

use Core\Controller;

class ServerController extends Controller
{
    public function index()
    {
        return $this->view('server.index');
    }
}
