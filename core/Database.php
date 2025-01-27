<?php

namespace Core;

use PDO;

class Database
{
    private static $instance = null;
    public PDO $pdo;


    private function __construct()
    {
        try {
            $this->pdo = new PDO(
                "mysql:host=" . Env::get('DB_HOST', '127.0.0.1') . ";dbname=" . Env::get('DB_NAME'),
                Env::get('DB_USER', 'root'),
                Env::get('DB_PASS', '')
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance(): self
    {
        if (static::$instance === null) {
            static::$instance = new Database();
        }
        return static::$instance;
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getTableSchema(string $table): array
    {
        $result = $this->query("DESCRIBE {$table}")->fetchAll(PDO::FETCH_ASSOC);
        $schema = [];
        foreach ($result as $column) {
            $schema[$column['Field']] = [
                'type' => $column['Type'],
                'null' => $column['Null'] === 'YES',
                'default' => $column['Default'],
            ];
        }
        return $schema;
    }
}
