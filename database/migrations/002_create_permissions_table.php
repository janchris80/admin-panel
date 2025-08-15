<?php

use Core\Migration;

class CreatePermissionsTable extends Migration
{
    public function up(): void
    {
        $this->createTable('permissions', function($table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('module', 50)->default('general');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down(): void
    {
        $this->dropTable('permissions');
    }
}
