<?php

namespace App\Controllers;

use Core\Controller;

class PermissionController extends Controller
{
    public function index()
    {
        // Code to show all Permission records
        return $this->view('permission.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('permission.create');
    }

    public function store()
    {
        // Code to store new Permission record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('permission.edit');
    }

    public function update($id)
    {
        // Code to update Permission record
    }

    public function destroy($id)
    {
        // Code to delete Permission record
    }
}
