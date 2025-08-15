<?php

namespace App\Controllers;

use Core\Controller;

class UserRoleController extends Controller
{
    public function index()
    {
        // Code to show all UserRole records
        return $this->view('user_role.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('user_role.create');
    }

    public function store()
    {
        // Code to store new UserRole record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('user_role.edit');
    }

    public function update($id)
    {
        // Code to update UserRole record
    }

    public function destroy($id)
    {
        // Code to delete UserRole record
    }
}
