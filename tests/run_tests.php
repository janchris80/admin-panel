<?php

echo "🧪 Admin Panel Test Suite\n";
echo "========================\n\n";

$tests = [
    'test_rbac_system.php' => 'RBAC System Test',
    'test_role_edit.php' => 'Role Edit & Permission Test'
];

foreach ($tests as $testFile => $testName) {
    echo "🔍 Running: $testName\n";
    echo str_repeat('-', 50) . "\n";
    
    try {
        include $testFile;
    } catch (Exception $e) {
        echo "❌ Test failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n" . str_repeat('=', 50) . "\n\n";
}

echo "✅ All tests completed!\n";
