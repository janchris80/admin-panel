<?php

use Core\Migration;

class CreateUserRolesTable extends Migration
{
    public function up(): void
    {
        $this->createTable('user_roles', function($table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('role_id');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            
            // Add unique constraint to prevent duplicate assignments
            $table->unique(['user_id', 'role_id']);
        });
    }

    public function down(): void
    {
        $this->dropTable('user_roles');
    }
}
