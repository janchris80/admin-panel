<?php

namespace App\Controllers;

use Core\Controller;

class RolePermissionController extends Controller
{
    public function index()
    {
        // Code to show all RolePermission records
        return $this->view('role_permission.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('role_permission.create');
    }

    public function store()
    {
        // Code to store new RolePermission record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('role_permission.edit');
    }

    public function update($id)
    {
        // Code to update RolePermission record
    }

    public function destroy($id)
    {
        // Code to delete RolePermission record
    }
}
