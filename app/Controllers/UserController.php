<?php

namespace App\Controllers;

use Core\Controller;

class UserController extends Controller
{
    public function index()
    {
        // Code to show all User records
        return $this->view('user.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('user.create');
    }

    public function store()
    {
        // Code to store new User record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('user.edit');
    }

    public function update($id)
    {
        // Code to update User record
    }

    public function destroy($id)
    {
        // Code to delete User record
    }
}
