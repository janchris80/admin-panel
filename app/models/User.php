<?php
require_once '../core/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function register($name, $email, $password, $role = 'developer') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $this->db->query("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)", [$name, $email, $hashedPassword, $role]);
    }

    public function getByEmail($email) {
        return $this->db->query("SELECT * FROM users WHERE email = ?", [$email])->fetch(PDO::FETCH_ASSOC);
    }
}
?>
