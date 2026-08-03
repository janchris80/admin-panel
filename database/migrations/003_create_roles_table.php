<?php

use CoreOld\Migration;

class CreateRolesTable extends Migration
{
    public function up(): void
    {
        $this->createTable('old_roles', function($table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->integer('is_system')->default(0);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down(): void
    {
        $this->dropTable('roles');
    }
}
