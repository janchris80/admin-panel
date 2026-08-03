<?php

require_once __DIR__ . '/../../autoload.php';
require_once __DIR__ . '/../../bootstrap.php';

use AppOld\Models\User;
use CoreOld\Database;

echo "Starting database seeding...\n";

try {
    // Check if users table exists
    if (!Database::tableExists('old_users')) {
        echo "✗ Users table does not exist. Run migrations first.\n";
        exit(1);
    }
    
    // Check if admin user already exists
    $existingUser = User::findByEmail('admin@example.com');
    if ($existingUser) {
        echo "✓ Admin user already exists\n";
        exit;
    }
    
    // Create admin user
    echo "Creating admin user... ";
    
    $adminUser = User::create([
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'admin@example.com',
        'password' => password_hash('password', PASSWORD_DEFAULT),
        'role' => 'admin'
    ]);
    
    if ($adminUser) {
        echo "✓ DONE\n";
        echo "Admin user created:\n";
        echo "Email: admin@example.com\n";
        echo "Password: password\n";
    } else {
        echo "✗ FAILED\n";
    }
    
} catch (Exception $e) {
    echo "✗ Seeding failed: " . $e->getMessage() . "\n";
    exit(1);
}
