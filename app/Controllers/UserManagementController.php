<?php

namespace App\Controllers;

use Core\Controller;

class UserManagementController extends Controller
{
    public function index()
    {
        // Code to show all SystemSearch records
        return $this->view('system_search.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('system_search.create');
    }

    public function store()
    {
        // Code to store new SystemSearch record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('system_search.edit');
    }

    public function update($id)
    {
        // Code to update SystemSearch record
    }

    public function destroy($id)
    {
        // Code to delete SystemSearch record
    }
}
