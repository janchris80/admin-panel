<?php

use CoreOld\Migration;

class CreateDbServersTable extends Migration
{
    public function up(): void
    {
        $this->createTable('old_db_servers', function ($table) {
            $table->id();

            // Basic Information
            $table->string('name'); // e.g., "Production MySQL", "Analytics PostgreSQL"
            $table->string('host'); // IP or hostname
            $table->integer('port')->default(3306); // Database port
            $table->string('db_type', 50)->default('mysql'); // mysql, postgresql, mongodb, redis, etc.
            $table->string('status', 50)->default('offline'); // online, offline, maintenance, error
            $table->string('environment', 50)->default('development'); // production, staging, development, testing

            // Connection Details
            $table->string('username'); // Database username
            $table->text('password')->nullable(); // Encrypted password
            $table->string('database_name')->nullable(); // Default database name
            $table->text('connection_string')->nullable(); // For complex connection strings
            $table->text('ssl_config')->nullable(); // JSON for SSL configuration

            // Server Relationship (NO FK constraint)
            $table->integer('physical_server_id')->nullable(); // Reference to servers table

            // Database Specific Configuration
            $table->string('version', 100)->nullable(); // MySQL 8.0, PostgreSQL 14, etc.
            $table->string('engine', 100)->nullable(); // InnoDB, MyISAM for MySQL
            $table->string('character_set', 50)->nullable(); // utf8mb4, latin1, etc.
            $table->string('timezone', 100)->nullable(); // Database timezone
            $table->integer('max_connections')->nullable(); // Maximum connections allowed

            // Storage and Performance
            $table->string('data_directory')->nullable(); // Path to data directory
            $table->integer('allocated_storage_gb')->nullable(); // Allocated storage in GB
            $table->integer('used_storage_gb')->nullable(); // Currently used storage

            // Monitoring and Health
            $table->timestamp('last_ping')->nullable(); // Last successful connection test
            $table->timestamp('last_backup')->nullable(); // Last backup timestamp
            $table->text('backup_schedule')->nullable(); // JSON for backup schedule configuration
            $table->text('health_metrics')->nullable(); // JSON for performance metrics

            // Integrity Check Configuration
            $table->boolean('integrity_check_enabled')->default(true);
            $table->timestamp('last_integrity_check')->nullable();
            $table->string('integrity_status', 50)->default('unknown'); // ok, warning, error, unknown
            $table->text('integrity_config')->nullable(); // JSON for integrity check settings

            // Security and Access
            $table->boolean('ssl_enabled')->default(false);
            $table->boolean('backup_enabled')->default(true);
            $table->text('allowed_ips')->nullable(); // JSON array of allowed IP addresses

            // Additional Information
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->text('tags')->nullable(); // JSON array for categorization

            // Timestamps
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        $this->dropTable('db_servers');
    }
}