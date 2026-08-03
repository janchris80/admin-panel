<?php

namespace App\Controllers;

use Core\Controller;

class NotificationController extends Controller
{
    public function index()
    {
        // Code to show all Notification records
        return $this->view('notification.index');
    }

    public function create()
    {
        // Code to show create form
        return $this->view('notification.create');
    }

    public function store()
    {
        // Code to store new Notification record
    }

    public function edit($id)
    {
        // Code to show edit form
        return $this->view('notification.edit');
    }

    public function update($id)
    {
        // Code to update Notification record
    }

    public function destroy($id)
    {
        // Code to delete Notification record
    }
}
