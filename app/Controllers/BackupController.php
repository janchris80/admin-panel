<?php

namespace App\Controllers;

use Core\Controller;

class BackupController extends Controller
{
    public function index()
    {
        // Code to show all Backup records
        return $this->view('backup.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('backup.create');
    }

    public function store()
    {
        // Code to store new Backup record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('backup.edit');
    }

    public function update($id)
    {
        // Code to update Backup record
    }

    public function destroy($id)
    {
        // Code to delete Backup record
    }
}
