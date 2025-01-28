<?php

namespace Core;

use PDO;

class Database
{
    private static $instance = null;
    public PDO $pdo;


    private function __construct()
    {
        // Retrieve database connection settings (could be from environment variables or config files)
        $dbHost = Env::get('DB_HOST');
        $dbName = Env::get('DB_NAME');
        $dbUser = Env::get('DB_USER');
        $dbPass = Env::get('DB_PASS');

        try {
            $this->pdo = new PDO(
                "mysql:host=$dbHost;dbname=$dbName",
                $dbUser,
                $dbPass
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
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
