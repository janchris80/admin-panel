<?php

use CoreOld\Migration;

class CreateSystemsTable extends Migration
{
    public function up(): void
    {
        $this->createTable('old_systems', function ($table) {
            $table->id();
            $table->integer('server_id'); // Foreign key to servers table
            $table->string('name'); // e.g., "Master System", "API Service"
            $table->string('type', 50)->default('application'); // application, service, website, api, etc.
            $table->text('directory_path'); // e.g., "/var/www/vhosts/rvbtsystem.com/master.rvbtsystem.com/"
            $table->string('status', 50)->default('active'); // active, inactive, maintenance, error
            $table->string('environment', 50)->default('development'); // production, staging, development, testing

            // System Details
            $table->string('version', 100)->nullable(); // System version
            $table->string('framework', 100)->nullable(); // Laravel, WordPress, Custom, etc.
            $table->string('language', 50)->nullable(); // PHP, Node.js, Python, etc.
            $table->string('port', 10)->nullable(); // If it runs on specific port
            $table->string('url', 255)->nullable(); // Access URL if applicable

            // Configuration
            $table->text('config_files')->nullable(); // JSON array of important config files
            $table->text('startup_command')->nullable(); // Command to start the system
            $table->text('health_check_url')->nullable(); // URL to check if system is healthy

            // Integrity Check Settings
            $table->boolean('enable_integrity_check')->default(true);
            $table->text('watch_directories')->nullable(); // JSON array of directories to monitor
            $table->text('exclude_patterns')->nullable(); // JSON array of patterns to exclude
            $table->timestamp('last_integrity_check')->nullable();
            $table->string('integrity_status', 50)->default('unknown'); // ok, changed, error, unknown

            // Source/Target Configuration (for future use)
            $table->boolean('is_source')->default(false); // Can be source for comparison
            $table->boolean('is_target')->default(true); // Can be target for comparison
            $table->integer('source_system_id')->nullable(); // Reference to source system

            // Additional Information
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->text('tags')->nullable(); // JSON array for categorization

            // Timestamps
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        $this->dropTable('systems');
    }
}