<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    public PDO $pdo;

    public function __construct()
    {
        $configPath = __DIR__ . '/../config/config.php';

        if (!file_exists($configPath)) {
            dd("Database configuration file not found.");
        }

        $config = include($configPath);

        if (!is_array($config) || !isset($config['db_host'], $config['db_name'], $config['db_user'], $config['db_pass'])) {
            dd("Invalid database configuration format.");
        }

        try {
            $this->pdo = new PDO(
                "mysql:host=" . $config['db_host'] . ";dbname=" . $config['db_name'],
                $config['db_user'],
                $config['db_pass']
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            dd("Database connection failed: " . $e->getMessage());
        }
    }

    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $errorCode = $e->getCode();
            $errorMessage = $e->getMessage();

            // Analyze error code or message to customize response
            if (str_contains($errorMessage, 'Data truncated for column')) {
                preg_match("/'([^']+)'/", $errorMessage, $matches);
                $column = $matches[1] ?? 'unknown';
                dd("Error: The value provided for column '{$column}' is too long or invalid.");
            } elseif (str_contains($errorMessage, 'not in ENUM')) {
                preg_match("/column '([^']+)'/", $errorMessage, $matches);
                $column = $matches[1] ?? 'unknown';
                dd("Error: The value provided for column '{$column}' is not a valid option.");
            } else {
                // Generic error message
                dd("Database error: {$errorMessage}");
            }
        }
    }

    public function getTableSchema(string $tableName): array
    {
        $schema = [];
        $query = "DESCRIBE {$tableName}";
        $result = $this->query($query)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($result as $column) {
            $schema[$column['Field']] = [
                'type' => $column['Type'],
                'null' => $column['Null'] === 'YES',
                'default' => $column['Default'],
            ];
        }

        return $schema;
    }

    public function validateData(array $data, array $schema): array
    {
        $errors = [];

        foreach ($data as $key => $value) {
            if (!isset($schema[$key])) {
                $errors[] = "Unknown column: {$key}";
                continue;
            }

            $column = $schema[$key];
            $type = $column['type'];

            // Handle ENUM validation
            if (str_contains($type, 'enum')) {
                preg_match("/enum\((.+)\)/", $type, $matches);
                $enumValues = str_getcsv($matches[1], ',', "'");
                if (!in_array($value, $enumValues)) {
                    $errors[] = "Invalid value for {$key}. Allowed: " . implode(', ', $enumValues);
                }
            }

            // Handle string length validation
            if (preg_match("/varchar\((\d+)\)/", $type, $matches)) {
                $maxLength = (int)$matches[1];
                if (strlen($value) > $maxLength) {
                    $errors[] = "Value for {$key} exceeds maximum length of {$maxLength}";
                }
            }

            // Handle INT/DECIMAL validation
            if (preg_match("/(int|decimal)/", $type)) {
                if (!is_numeric($value)) {
                    $errors[] = "{$key} must be a numeric value.";
                }
            }

            // Handle NOT NULL
            if (!$column['null'] && is_null($value)) {
                $errors[] = "{$key} cannot be null.";
            }
        }

        return $errors;
    }

}