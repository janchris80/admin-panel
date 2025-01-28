<?php

namespace App\Services;

use phpseclib3\Net\SSH2;
use App\Models\Server;
use Exception;

class ServerService
{
    public function getServerStats($serverId)
    {
        // Step 1: Use the Server model to fetch server details from the database
        $server = Server::find($serverId);  // Assuming 'find' method exists in your base Model class

        if (!$server) {
            throw new Exception('Server not found');
        }

        // Step 2: Establish SSH connection using phpseclib
        $ssh = new SSH2($server['host']);

        // Step 3: Login using either password or private key
        if (!empty($server['private_key'])) {
            if (!$ssh->login($server['username'], $server['private_key'])) {
                throw new Exception("Failed to login using private key.");
            }
        } else if (!empty($server['password'])) {
            if (!$ssh->login($server['username'], $server['password'])) {
                throw new Exception("Failed to login using password.");
            }
        } else {
            throw new Exception("No valid SSH authentication method found.");
        }

        // Step 4: Run commands to get system resources (CPU, RAM, Disk usage)
        $cpuUsage = $ssh->exec("top -bn1 | grep 'Cpu(s)'");
        $ramUsage = $ssh->exec("free -m");
        $diskUsage = $ssh->exec("df -h");

        // Return the server resource data
        return [
            'cpu_usage' => $cpuUsage,
            'ram_usage' => $ramUsage,
            'disk_usage' => $diskUsage
        ];
    }
}
