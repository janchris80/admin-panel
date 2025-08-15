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
        $servers = [];
        foreach (Server::all() as $server) {
            try {
                // Use the service to get server stats
                $serverService = new ServerService();
                $serverStats = $serverService->getServerHealth($server->id);
                $servers[] = $serverStats;
            } catch (Exception $e) {
                // Handle errors, possibly log them
                $errors = ErrorHandler::format($e->getMessage());
            }
        }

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
            $serverStats = $serverService->getServerHealth($id);

            return $this->view('server.stats', compact('serverStats'));
        } catch (Exception $e) {
            // Handle errors, possibly log them
            $errors = ErrorHandler::format($e->getMessage());
            return $this->view('server.error', compact('errors'));
        }
    }

    public function streamStats($serverId)
    {
        // Set headers for Server-Sent Events (SSE)
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');

        // Create an instance of ServerService
        $serverService = new ServerService();

        try {
            // Continuously fetch and stream stats
            foreach ($serverService->getServerStats($serverId) as $stats) {
                echo "data: " . json_encode($stats) . "\n\n";
                ob_flush();
                flush();

                // Break the loop if the client disconnects
                if (connection_aborted()) {
                    break;
                }
            }
        } catch (Exception $e) {
            echo "data: " . json_encode(['error' => $e->getMessage()]) . "\n\n";
            ob_flush();
            flush();
        }
    }

    public function dis()
    {
        return $this->view('server.dis');
    }

    public function test($id, $ip, Request $request)
    {
        dd($id, $ip, $request->all());
    }
}
