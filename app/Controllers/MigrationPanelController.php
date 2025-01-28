<?php

namespace App\Controllers;

use Core\Controller;

class MigrationPanelController extends Controller
{
    public function index()
    {
        return $this->view('migration-panel.index');
    }
}
