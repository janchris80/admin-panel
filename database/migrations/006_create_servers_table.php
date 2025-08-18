<?php

use Core\Migration;

class CreateServersTable extends Migration
{
    public function up(): void
    {
        $this->createTable('servers', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('host'); // IP or hostname of the server

            // Server categorization
            $table->string('server_type', 50)->default('remote'); // local, remote, production, staging, development
            $table->string('status', 50)->default('offline'); // online, offline, maintenance, warning
            $table->string('environment', 50)->default('development'); // production, staging, development, testing

            // Server Specifications
            $table->string('os_type', 100)->nullable(); // Operating System (Linux, Windows, macOS)
            $table->string('os_version', 100)->nullable(); // OS Version
            $table->integer('cpu_cores')->nullable(); // Number of CPU cores
            $table->integer('ram_gb')->nullable(); // RAM in GB
            $table->integer('disk_gb')->nullable(); // Disk space in GB

            // Connection Details
            $table->string('username');
            $table->text('password')->nullable(); // Optional, used for password-based authentication
            $table->text('private_key')->nullable(); // Optional, for private key-based authentication
            $table->integer('port')->default(22); // SSH port (default is 22)

            // Additional Information
            $table->text('description')->nullable(); // Server description/purpose
            $table->string('location')->nullable(); // Physical location or data center
            $table->text('tags')->nullable(); // JSON array of tags for categorization

            // Monitoring
            $table->timestamp('last_ping')->nullable(); // Last successful ping
            $table->timestamp('last_backup')->nullable(); // Last backup timestamp
            $table->integer('uptime_seconds')->default(0); // Server uptime in seconds

            // Timestamps
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            $table->timestamp('deleted_at')->nullable(); // Soft delete support
        });
    }

    public function down(): void
    {
        $this->dropTable('servers');
    }
}