<?php
namespace Core;

use PDO;
use PDOException;

class Database {
    private $pdo;

    public function __construct() {
        $configPath = __DIR__ . '/../config/config.php';

        if (!file_exists($configPath)) {
            die("Database configuration file not found.");
        }

        $config = include($configPath);

        if (!is_array($config) || !isset($config['db_host'], $config['db_name'], $config['db_user'], $config['db_pass'])) {
            die("Invalid database configuration format.");
        }

        try {
            $this->pdo = new PDO(
                "mysql:host=" . $config['db_host'] . ";dbname=" . $config['db_name'],
                $config['db_user'],
                $config['db_pass']
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}