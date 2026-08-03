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
        $ssh = new SSH2($server->host);

        // Step 3: Login using either password or private key
        if (!empty($server->private_key)) {
            if (!$ssh->login($server->username, $server->private_key)) {
                throw new Exception("Failed to login using private key.");
            }
        } else if (!empty($server->password)) {
            if (!$ssh->login($server->username, $server->password)) {
                throw new Exception("Failed to login using password.");
            }
        } else {
            throw new Exception("No valid SSH authentication method found.");
        }

        // Step 4: Run commands to get system resources (CPU, RAM, Disk usage)
        $cpuUsage = $ssh->exec("top -bn1 | grep 'Cpu(s)'");
        $ramUsage = $ssh->exec("free -m");
        $diskUsage = $ssh->exec("df -h");
        $list = $ssh->exec('ls -l /var/www/vhosts/rvbusinesstech.com/members.rvbusinesstech.com/');

        // Return the server resource data
        return [
            'cpu_usage' => $cpuUsage ?? '',
            'ram_usage' => $ramUsage ?? '',
            'disk_usage' => $diskUsage ?? '',
            'list' => $list ?? ''
        ];
    }

    public function getServerStats1($serverId)
    {
        // Fetch server details from the database
        $server = Server::find($serverId);

        if (!$server) {
            throw new Exception('Server not found');
        }

        // Establish SSH connection
        $ssh = new SSH2($server->host);

        // Login using either password or private key
        if (!empty($server->private_key)) {
            if (!$ssh->login($server->username, $server->private_key)) {
                throw new Exception("Failed to login using private key.");
            }
        } else if (!empty($server->password)) {
            if (!$ssh->login($server->username, $server->password)) {
                throw new Exception("Failed to login using password.");
            }
        } else {
            throw new Exception("No valid SSH authentication method found.");
        }

        // Continuously fetch stats
        while (true) {
            $cpuUsage = $ssh->exec("top -bn1 | grep 'Cpu(s)'");
            $ramUsage = $ssh->exec("free -m");
            $diskUsage = $ssh->exec("df -h");

            // Return the server resource data
            yield [
                'cpu_usage' => $cpuUsage,
                'ram_usage' => $ramUsage,
                'disk_usage' => $diskUsage
            ];

            // Wait for 1 second before fetching the next update
            sleep(1);
        }
    }

    public function getServerHealth($serverId)
    {
        $server = Server::find($serverId);
        if (!$server) {
            throw new Exception('Server not found');
        }

        $ssh = new SSH2($server->host, $server->port);
        if (!empty($server->private_key)) {
            if (!$ssh->login($server->username, $server->private_key)) {
                throw new Exception("Failed to login using private key.");
            }
        } elseif (!empty($server->password)) {
            if (!$ssh->login($server->username, $server->password)) {
                throw new Exception("Failed to login using password.");
            }
        } else {
            throw new Exception("No valid SSH authentication method found.");
        }

        // Run all commands at once to minimize SSH calls
        $commands = <<<EOD
        echo "CPU:$(top -bn1 | grep 'Cpu(s)' | sed 's/.*, *\([0-9.]*\)%* id.*/\1/' | awk '{print 100 - $1}')"
        echo "RAM:$(free -m | awk '/Mem/ {print $3/$2 * 100.0}')"
        echo "DISK:$(df -h | grep '/dev/sda' | awk '{print $5}' | sed 's/%//')"
        echo "WEB_APPS:$(ps aux | grep php-fpm | grep -v grep | wc -l)"
        echo "NGINX:$(systemctl is-active nginx)"
        echo "APACHE:$(systemctl is-active apache2)"
EOD;

        $output = $ssh->exec($commands);

        // Parse the output into an array
        $results = [];
        foreach (explode("\n", trim($output)) as $line) {
            list($key, $value) = explode(":", $line);
            $results[strtolower($key)] = trim($value);
        }

        // Calculate health
        $health = $this->calculateHealth($results['cpu'], $results['ram'], $results['disk']);

        return [
            'health' => $health,
            'status' => $health < 75 ? 'Offline' : 'Online',
            'health_color' => $this->getHealthColor($health),
            'cpu_usage' => $results['cpu'],
            'ram_usage' => $results['ram'],
            'disk_usage' => $results['disk'],
            'running_web_apps' => $results['web_apps'],
            'web_server_status' => ($results['nginx'] === 'active' || $results['apache'] === 'active') ? 'Running' : 'Stopped',
            'server' => $server,
            'running' => $this->getActiveWebServices($ssh),
        ];
    }

    public function getServerHealth1($serverId)
    {
        // Step 1: Fetch server details from the database
        $server = Server::find($serverId);
        if (!$server) {
            throw new Exception('Server not found');
        }

        // Step 2: Establish SSH connection
        $ssh = new SSH2($server->host);
        if (!empty($server->private_key)) {
            if (!$ssh->login($server->username, $server->private_key)) {
                throw new Exception("Failed to login using private key.");
            }
        } elseif (!empty($server->password)) {
            if (!$ssh->login($server->username, $server->password)) {
                throw new Exception("Failed to login using password.");
            }
        } else {
            throw new Exception("No valid SSH authentication method found.");
        }

        // Step 3: Fetch system stats via SSH
        $cpuUsage = $this->getCpuUsage($ssh);
        $ramUsage = $this->getRamUsage($ssh);
        $diskUsage = $this->getDiskUsage($ssh);
        $runningApp = $this->getHostedSitesCount($ssh);
        $getRunningWebsites = $this->getRunningWebsites($ssh);
        $getRunningWebApps = $this->getRunningWebApps($ssh);
        $getActiveWebServices = $this->getActiveWebServices($ssh);

        // Step 4: Calculate the server health score
        $health = $this->calculateHealth($cpuUsage, $ramUsage, $diskUsage);

        // Step 5: Return health status and color
        return [
            'health' => $health,
            'status' => $health < 75 ? 'Offline' : 'Online',
            'health_color' => $this->getHealthColor($health),
            'server' => $server,
            'running' => $runningApp,
            'running_websites' => $getRunningWebsites,
            'running_web_apps' => $getRunningWebApps,
            'active_web_services' => $getActiveWebServices,
        ];
    }

    private function getCpuUsage(SSH2 $ssh)
    {
        // Get CPU usage using `top` command or alternative method
        $cpuUsage = $ssh->exec("top -bn1 | grep 'Cpu(s)' | sed 's/.*, *\([0-9.]*\)%* id.*/\1/' | awk '{print 100 - $1}'");
        return (float)trim($cpuUsage); // Assuming the output is a percentage
    }

    private function getRamUsage(SSH2 $ssh)
    {
        // Get RAM usage using `free -m` or similar
        $ramUsage = $ssh->exec("free -m | grep Mem | awk '{print $3/$2 * 100.0}'");
        return (float)trim($ramUsage); // Return percentage of used RAM
    }

    private function getDiskUsage(SSH2 $ssh)
    {
        // Get disk usage using `df -h` or similar
        $diskUsage = $ssh->exec("df -h | grep '/dev/sda' | awk '{print $5}' | sed 's/%//'");
        return (float)trim($diskUsage); // Return percentage of disk usage
    }

    private function calculateHealth($cpuUsage, $ramUsage, $diskUsage): float
    {
        // Define the weight for each metric (you can adjust these values)
        $cpuWeight = 0.6;
        $ramWeight = 0.5;
        $diskWeight = 0.5;

        // Calculate the overall health score (weighted average)
        return ((float)$cpuUsage * $cpuWeight) + ((float)$ramUsage * $ramWeight) + ((float)$diskUsage * $diskWeight);
    }

    private function getHealthColor($health)
    {
        // Return a color based on the health percentage
        if ($health >= 80) {
            return 'green';  // Healthy
        } elseif ($health >= 50) {
            return 'yellow';  // Moderate
        } else {
            return 'red';  // Critical
        }
    }

    private function getRunningWebsites(SSH2 $ssh)
    {
        // Get the count of virtual hosts for Apache
        $apacheCount = trim($ssh->exec("apachectl -S | grep 'namevhost' | wc -l"));

        // Get the count of server blocks for NGINX
        $nginxCount = trim($ssh->exec("grep 'server_name' /etc/nginx/sites-enabled/* | wc -l"));

        // Choose the one in use (whichever is higher, assuming one web server is used)
        return max((int)$apacheCount, (int)$nginxCount);
    }

    private function getRunningWebApps(SSH2 $ssh)
    {
        // Get the count of PHP, Node.js, and Python-based apps
        $phpFpmCount = trim($ssh->exec("ps aux | grep php-fpm | grep -v grep | wc -l"));
        $nodeCount = trim($ssh->exec("ps aux | grep node | grep -v grep | wc -l"));
        $pythonCount = trim($ssh->exec("ps aux | grep gunicorn | grep -v grep | wc -l"));

        // Sum them to get the total number of running web apps
        return (int)$phpFpmCount + (int)$nodeCount + (int)$pythonCount;
    }

    private function getActiveWebServices(SSH2 $ssh)
    {
        return trim($ssh->exec("netstat -tulnp | grep LISTEN | grep -E ':80|:443|:3000|:8000|:8080' | wc -l"));
    }

    private function getHostedSitesCount(SSH2 $ssh)
    {
        return trim($ssh->exec("ls -d /var/www/*/ | wc -l"));
    }

    private function getServerUptime(SSH2 $ssh)
    {
        return $ssh->exec("uptime -p");
    }

    private function getLoadAverage(SSH2 $ssh)
    {
        return $ssh->exec("uptime | awk -F'load average:' '{print $2}'");
    }

    private function getOpenPorts(SSH2 $ssh)
    {
        return $ssh->exec("netstat -tulnp | grep LISTEN");
    }

    private function isWebServerRunning(SSH2 $ssh)
    {
        $apacheStatus = $ssh->exec("systemctl is-active apache2");
        $nginxStatus = $ssh->exec("systemctl is-active nginx");

        return (trim($apacheStatus) === 'active' || trim($nginxStatus) === 'active');
    }

}
