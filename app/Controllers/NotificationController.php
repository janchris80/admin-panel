<?php

namespace App\Controllers;

use Core\Controller;

class NotificationController extends Controller
{
    public function index()
    {
        return $this->view('notification.index');
    }
}
