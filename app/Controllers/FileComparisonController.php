<?php

namespace App\Controllers;

use Core\Controller;

class FileComparisonController extends Controller
{
    public function index()
    {
        return $this->view('file-comparison.index');
    }
}
