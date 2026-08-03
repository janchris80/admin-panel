<?php

use CoreOld\Migration;

class CreateRolePermissionsTable extends Migration
{
    public function up(): void
    {
        $this->createTable('old_role_permissions', function($table) {
            $table->id();
            $table->integer('role_id');
            $table->integer('permission_id');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            
            // Add unique constraint to prevent duplicate assignments
            $table->unique(['role_id', 'permission_id']);
        });
    }

    public function down(): void
    {
        $this->dropTable('old_role_permissions');
    }
}
