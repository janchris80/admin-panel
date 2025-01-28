<?php

namespace App\Controllers;

use Core\Controller;

class FileController extends Controller
{
    public function index()
    {
        // Code to show all File records
        return $this->view('file.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('file.create');
    }

    public function store()
    {
        // Code to store new File record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('file.edit');
    }

    public function update($id)
    {
        // Code to update File record
    }

    public function destroy($id)
    {
        // Code to delete File record
    }
}
