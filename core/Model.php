<?php
namespace Core;

use Core\Database;
use PDO;

class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = new Database();
    }

    /**
     * Find a single record by ID.
     *
     * @param int $id
     * @return mixed
     */
    public function find($id) {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Retrieve all records from the table.
     *
     * @return array
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insert a new record into the table.
     *
     * @param array $data
     * @return bool
     */
    public function insert($data) {
        $columns = implode(',', array_keys($data));
        $values = implode(',', array_fill(0, count($data), '?'));
        $stmt = $this->db->query("INSERT INTO {$this->table} ({$columns}) VALUES ({$values})", array_values($data));
        return $stmt;
    }

    /**
     * Update a record in the table by ID.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $setPart = implode(' = ?, ', array_keys($data)) . ' = ?';
        $stmt = $this->db->query("UPDATE {$this->table} SET {$setPart} WHERE id = ?", array_merge(array_values($data), [$id]));
        return $stmt;
    }

    /**
     * Delete a record from the table by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db->query("DELETE FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt;
    }
}