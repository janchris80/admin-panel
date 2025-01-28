<?php

namespace App\Controllers;

use Core\Controller;

class ServerController extends Controller
{
    public function index()
    {
        // Code to show all Server records
        return $this->view('server.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('server.create');
    }

    public function store()
    {
        // Code to store new Server record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('server.edit');
    }

    public function update($id)
    {
        // Code to update Server record
    }

    public function destroy($id)
    {
        // Code to delete Server record
    }
}
