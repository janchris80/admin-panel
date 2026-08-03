<?php

use CoreOld\Migration;

class CreateUsersTable extends Migration
{
    public function up(): void
    {
        $this->createTable('old_users', function($table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 50)->default('user');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    public function down(): void
    {
        $this->dropTable('old_users');
    }
}
