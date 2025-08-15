<?php

// /bin/makeMigration.php

require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer autoloader

$migrationName = $argv[1] ?? null;

if ($migrationName) {
    // Directories
    $migrationDir = __DIR__ . '/../migrations/';

    // Generate the migration filename with timestamp (e.g., 2025_01_28_000000_create_products_table.php)
    $timestamp = date('Y_m_d_His'); // Format timestamp as YYYY_MM_DD_HHMMSS
    $filename = $migrationDir . $timestamp . '_create_' . strtolower($migrationName) . '.php';

    // Migration template using an anonymous class
    $migrationTemplate = "<?php

namespace Migrations;

use Core\Migration;

return new class extends Migration
{
    public function up()
    {
        \$database = Database::getInstance();
        \$sql = '
            CREATE TABLE IF NOT EXISTS " . strtolower($migrationName) . " (
                id INT AUTO_INCREMENT PRIMARY KEY,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                deleted_at TIMESTAMP NULL
            )
        ';
        \$database->query(\$sql);
    }

    public function down()
    {
        \$database = Database::getInstance();
        \$sql = 'DROP TABLE IF EXISTS " . strtolower($migrationName) . "';
        \$database->query(\$sql);
    }
};
";

    // Create the migration file
    file_put_contents($filename, $migrationTemplate);

    echo "Migration file created: {$filename}\n";
} else {
    echo "Usage: php makeMigration.php <MigrationName>\n";
}
