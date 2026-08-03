<?php

namespace AppOld\Services;

use AppOld\Models\Server;
use AppOld\Models\System;
use phpseclib3\Net\SSH2;
use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Crypt\RSA;
use Exception;

class FileService
{
    /**
     * Get file listing from a system (local or remote)
     */
    public function getFileListing(System $system, string $path = '/'): array
    {
        $server = $system->getServer();
        
        if (!$server) {
            throw new Exception('System has no associated server');
        }

        if ($server->server_type === Server::TYPE_LOCAL) {
            return $this->getLocalFileListing($system->directory_path . $path);
        } else {
            return $this->getRemoteFileListing($server, $system->directory_path . $path);
        }
    }

    /**
     * Get file listing from local filesystem
     */
    private function getLocalFileListing(string $path): array
    {
        if (!is_dir($path)) {
            throw new Exception("Directory does not exist: {$path}");
        }

        $files = [];
        $items = scandir($path);

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $fullPath = $path . '/' . $item;
            $relativePath = str_replace($path, '', $fullPath);
            
            $files[] = [
                'name' => $item,
                'type' => is_dir($fullPath) ? 'directory' : 'file',
                'path' => $relativePath,
                'size' => is_file($fullPath) ? filesize($fullPath) : null,
                'modified' => is_file($fullPath) ? filemtime($fullPath) : null,
                'permissions' => substr(sprintf('%o', fileperms($fullPath)), -4)
            ];
        }

        // Sort: directories first, then files, both alphabetically
        usort($files, function($a, $b) {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'directory' ? -1 : 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });

        return $files;
    }

    /**
     * Get file listing from remote server via SSH
     */
    private function getRemoteFileListing(Server $server, string $path): array
    {
        $ssh = $this->createSSHConnection($server);
        
        if (!$ssh->isConnected()) {
            throw new Exception('Failed to connect to remote server');
        }

        try {
            // List files in directory
            $command = "ls -la " . escapeshellarg($path);
            $output = $ssh->exec($command);
            
            if ($ssh->getExitStatus() !== 0) {
                throw new Exception('Failed to list directory contents');
            }

            return $this->parseLsOutput($output, $path);
        } finally {
            $ssh->disconnect();
        }
    }

    /**
     * Create SSH connection to remote server
     */
    private function createSSHConnection(Server $server): SSH2
    {
        $ssh = new SSH2($server->host, $server->port ?: 22);
        
        if ($server->private_key) {
            // Use private key authentication
            $key = PublicKeyLoader::load($server->private_key);
            if (!$ssh->login($server->username, $key)) {
                throw new Exception('SSH authentication failed with private key');
            }
        } else {
            // Use password authentication
            if (!$ssh->login($server->username, $server->password)) {
                throw new Exception('SSH authentication failed with password');
            }
        }

        return $ssh;
    }

    /**
     * Parse ls -la output into structured data
     */
    private function parseLsOutput(string $output, string $basePath): array
    {
        $files = [];
        $lines = explode("\n", trim($output));

        foreach ($lines as $line) {
            if (empty($line) || strpos($line, 'total') === 0) {
                continue;
            }

            $parts = preg_split('/\s+/', $line, 9);
            if (count($parts) < 9) {
                continue;
            }

            $permissions = $parts[0];
            $size = $parts[4];
            $modified = $parts[5] . ' ' . $parts[6] . ' ' . $parts[7];
            $name = $parts[8];

            if ($name === '.' || $name === '..') {
                continue;
            }

            $type = $permissions[0] === 'd' ? 'directory' : 'file';
            $relativePath = str_replace($basePath, '', $basePath . '/' . $name);

            $files[] = [
                'name' => $name,
                'type' => $type,
                'path' => $relativePath,
                'size' => $type === 'file' ? (int)$size : null,
                'modified' => $type === 'file' ? strtotime($modified) : null,
                'permissions' => substr($permissions, 1)
            ];
        }

        // Sort: directories first, then files, both alphabetically
        usort($files, function($a, $b) {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'directory' ? -1 : 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });

        return $files;
    }

    /**
     * Get file content for integrity checking
     */
    public function getFileContent(System $system, string $filePath): string
    {
        $server = $system->getServer();
        
        if (!$server) {
            throw new Exception('System has no associated server');
        }

        if ($server->server_type === Server::TYPE_LOCAL) {
            return $this->getLocalFileContent($system->directory_path . $filePath);
        } else {
            return $this->getRemoteFileContent($server, $system->directory_path . $filePath);
        }
    }

    /**
     * Get file content from local filesystem
     */
    private function getLocalFileContent(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new Exception("File does not exist: {$filePath}");
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new Exception("Failed to read file: {$filePath}");
        }

        return $content;
    }

    /**
     * Get file content from remote server via SSH
     */
    private function getRemoteFileContent(Server $server, string $filePath): string
    {
        $ssh = $this->createSSHConnection($server);
        
        if (!$ssh->isConnected()) {
            throw new Exception('Failed to connect to remote server');
        }

        try {
            $command = "cat " . escapeshellarg($filePath);
            $output = $ssh->exec($command);
            
            if ($ssh->getExitStatus() !== 0) {
                throw new Exception('Failed to read remote file');
            }

            return $output;
        } finally {
            $ssh->disconnect();
        }
    }

    /**
     * Calculate file hash for integrity checking
     */
    public function getFileHash(System $system, string $filePath): string
    {
        $content = $this->getFileContent($system, $filePath);
        return hash('sha256', $content);
    }

    /**
     * Check if file exists on system
     */
    public function fileExists(System $system, string $filePath): bool
    {
        $server = $system->getServer();
        
        if (!$server) {
            return false;
        }

        if ($server->server_type === Server::TYPE_LOCAL) {
            return file_exists($system->directory_path . $filePath);
        } else {
            return $this->remoteFileExists($server, $system->directory_path . $filePath);
        }
    }

    /**
     * Check if file exists on remote server
     */
    private function remoteFileExists(Server $server, string $filePath): bool
    {
        $ssh = $this->createSSHConnection($server);
        
        if (!$ssh->isConnected()) {
            return false;
        }

        try {
            $command = "test -f " . escapeshellarg($filePath) . " && echo 'exists'";
            $output = $ssh->exec($command);
            return trim($output) === 'exists';
        } finally {
            $ssh->disconnect();
        }
    }

    /**
     * Get file modification time
     */
    public function getFileModifiedTime(System $system, string $filePath): ?int
    {
        $server = $system->getServer();
        
        if (!$server) {
            return null;
        }

        if ($server->server_type === Server::TYPE_LOCAL) {
            $fullPath = $system->directory_path . $filePath;
            return file_exists($fullPath) ? filemtime($fullPath) : null;
        } else {
            return $this->getRemoteFileModifiedTime($server, $system->directory_path . $filePath);
        }
    }

    /**
     * Get file modification time from remote server
     */
    private function getRemoteFileModifiedTime(Server $server, string $filePath): ?int
    {
        $ssh = $this->createSSHConnection($server);
        
        if (!$ssh->isConnected()) {
            return null;
        }

        try {
            $command = "stat -c %Y " . escapeshellarg($filePath);
            $output = $ssh->exec($command);
            
            if ($ssh->getExitStatus() !== 0) {
                return null;
            }

            return (int)trim($output);
        } finally {
            $ssh->disconnect();
        }
    }
}
