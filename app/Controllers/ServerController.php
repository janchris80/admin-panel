<?php

namespace App\Controllers;

use App\Models\Server;
use App\Services\ServerService;
use Core\Controller;
use Core\ErrorHandler;
use Core\Request;
use Exception;

class ServerController extends Controller
{
    public function index()
    {
        $servers = Server::all();

        return $this->view('server.index', compact('servers'));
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

    public function showStats($id, Request $request) // $id is a positional argument, $request is the last argument
    {
        try {
            // Use the service to get server stats
            $serverService = new ServerService();
            $serverStats = $serverService->getServerStats($id);

            dd($serverStats);
            // Pass data to the view
            return $this->view('server.stats', compact('serverStats'));
        } catch (Exception $e) {
            // Handle errors, possibly log them
            $errors = ErrorHandler::format($e->getMessage());
            return $this->view('server.error', compact('errors'));
        }
    }
}
