<?php

require_once __DIR__ . '/../vendor/autoload.php'; // Load Composer autoloader

$modelName = $argv[1] ?? null;
$options = $argv[2] ?? null;

if ($modelName) {
    // Directories
    $modelDir = __DIR__ . '/../app/Models/';
    $controllerDir = __DIR__ . '/../app/Controllers/';
    $migrationDir = __DIR__ . '/../migrations/';

    // Convert model name to snake_case for the view directory
    $viewDirName = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $modelName));  // E.g., ProductOrder -> product_order
    $viewDir = __DIR__ . '/../app/Views/' . $viewDirName;  // Singular view directory for model

    // Improved pluralization for table name with irregular cases like 'search' -> 'searches'
    $tableName = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $modelName)); // E.g., ProductOrder -> product_order

    // Handle irregular pluralizations
    if (preg_match('/(search)$/i', $tableName)) {
        $tableName .= 'es'; // Converts 'search' to 'searches'
    } else {
        $tableName = rtrim($tableName, 's') . 's'; // Adds 's' for regular pluralization
    }

    // Model file
    $modelFilename = $modelDir . ucfirst($modelName) . '.php';
    $modelTemplate = "<?php

namespace App\Models;

use Core\Model;

class " . ucfirst($modelName) . " extends Model
{
    protected static \$table = '$tableName';
}
";
    if (strpos($options, 'm') !== false || strpos($options, 'v') === false) {
        file_put_contents($modelFilename, $modelTemplate);
    }

    // Migration file
    $timestamp = date('Y_m_d_His');
    $migrationFilename = $migrationDir . $timestamp . '_create_' . $tableName . '_table.php';

    // Generate migration class name (pluralized version of the table name)
    $migrationClassName = 'Create' . ucfirst($tableName) . 'Table';

    $migrationTemplate = "<?php

namespace Migrations;

use Core\Database;

class $migrationClassName
{
    public function up()
    {
        \$database = Database::getInstance();
        \$sql = '
            CREATE TABLE IF NOT EXISTS $tableName (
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
        \$sql = 'DROP TABLE IF EXISTS $tableName';
        \$database->query(\$sql);
    }
}
";

    if (strpos($options, 'c') !== false || strpos($options, 'm') !== false) {
        file_put_contents($migrationFilename, $migrationTemplate);
    }

    // Controller file (no plural 's' in the name)
    $controllerFilename = $controllerDir . ucfirst($modelName) . 'Controller.php';
    $controllerTemplate = "<?php

namespace App\Controllers;

use Core\Controller;

class " . ucfirst($modelName) . "Controller extends Controller
{
    public function index()
    {
        // Code to show all " . ucfirst($modelName) . " records
        return \$this->view('$viewDirName.index');
    }

    public function create()
    {
        // Code to show create form
        return \$this->view('$viewDirName.create');
    }

    public function store()
    {
        // Code to store new " . ucfirst($modelName) . " record
    }

    public function edit(\$id)
    {
        // Code to show edit form
        return \$this->view('$viewDirName.edit');
    }

    public function update(\$id)
    {
        // Code to update " . ucfirst($modelName) . " record
    }

    public function destroy(\$id)
    {
        // Code to delete " . ucfirst($modelName) . " record
    }
}
";
    if (strpos($options, 'c') !== false || strpos($options, 'v') === false) {
        file_put_contents($controllerFilename, $controllerTemplate);
    }

    // Optionally, create the view if -v option is provided
    if (strpos($options, 'v') !== false) {
        // Set the title with space-separated words
        $title = ucfirst(str_replace('_', ' ', $viewDirName)) . ' | Imagine Web LLC';

        // Generate the heading
        $heading = ucfirst(str_replace('_', ' ', $viewDirName)) . 's'; // pluralized heading

        $viewFilename = $viewDir . '/index.php';
        $viewTemplate = "<?php
\$active = '$viewDirName'; 
\$title = '$title'; 
?>

<h1 class='underline text-lg font-bold text-primary'>$heading</h1>
";
        if (!is_dir($viewDir)) {
            mkdir($viewDir, 0777, true);
        }
        file_put_contents($viewFilename, $viewTemplate);
    }

    echo "Model, Migration, and Controller for {$modelName} created successfully.\n";

    // If view option is provided
    if (strpos($options, 'v') !== false) {
        echo "View for {$modelName} created at {$viewFilename}\n";
    }
} else {
    echo "Usage: php makeModel.php <ModelName> [-v] [-c] [-m]\n";
    echo "-v: Create View\n";
    echo "-c: Create Controller\n";
    echo "-m: Create Migration\n";
}
