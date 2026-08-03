<?php

namespace App\Controllers;

use Core\Controller;

class RoleController extends Controller
{
    public function index()
    {
        // Code to show all Role records
        return $this->view('role.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('role.create');
    }

    public function store()
    {
        // Code to store new Role record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('role.edit');
    }

    public function update($id)
    {
        // Code to update Role record
    }

    public function destroy($id)
    {
        // Code to delete Role record
    }
}
