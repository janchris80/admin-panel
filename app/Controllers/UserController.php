<?php

namespace App\Controllers;

use Core\Controller;
use Core\Request;

class UserController extends Controller
{

    public function index()
    {
        return "Displaying all users";
    }

    public function store(Request $request)
    {
        $name = $request->input('name');
        return "Creating a user with name: $name";
    }

    public function update(Request $request, $id)
    {
        $name = $request->input('name');
        return "Updating user $id with name: $name";
    }

    public function patch(Request $request, $id)
    {
        $email = $request->input('email');
        return "Partially updating user $id with email: $email";
    }

    public function destroy($id)
    {
        return "Deleting user with ID: $id";
    }
}