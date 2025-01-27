<?php
class Database {
    private $pdo;

    public function __construct() {
        $config = include('../config/config.php');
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
?>
