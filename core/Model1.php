<?php

namespace Core;

use PDO;

class Model1
{
    protected static Database $db;
    protected static $table;

    protected static string $query = '';
    protected static array $bindings = [];

    public function __construct()
    {
        self::$db = new Database();
    }

    /**
     * Find a single record by ID.
     *
     * @param int $id
     * @return mixed
     */
    public static function find($id)
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Insert a new record into the table.
     *
     * @param array $data
     * @return bool
     */
    public static function insert(array $data): bool
    {
        self::validate($data);

        // Prepare and execute the query
        $columns = implode(',', array_keys($data));
        $table = static::$table;
        $values = implode(',', array_fill(0, count($data), '?'));
        $stmt = self::$db->query("INSERT INTO {$table} ({$columns}) VALUES ({$values})", array_values($data));
        return (bool)$stmt;
    }

    private static function validate($data): void
    {
        // Get schema details for the table
        $schema = self::$db->getTableSchema(static::$table);

        // Validate data against schema
        $validationErrors = self::$db->validateData($data, $schema);
        if (!empty($validationErrors)) {
            // Log or handle validation errors
            die("Validation Errors: " . implode(', ', $validationErrors));
        }
    }

    public static function create(array $data): array
    {
        static::validate($data);

        // Prepare and execute the query
        $columns = implode(',', array_keys($data));
        $table = static::$table;
        $values = implode(',', array_fill(0, count($data), '?'));
        static::$db->query("INSERT INTO {$table} ({$columns}) VALUES ({$values})", array_values($data));

        // Get the last inserted ID
        $lastInsertId = static::$db->pdo->lastInsertId();

        // Fetch and return the inserted row
        $stmt = static::$db->query("SELECT * FROM {$table} WHERE id = ?", [$lastInsertId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Update a record in the table by ID.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function update($id, $data)
    {
        static::validate($data);

        $table = static::$table;
        $setPart = implode(' = ?, ', array_keys($data)) . ' = ?';
        return static::$db->query("UPDATE {$table} SET {$setPart} WHERE id = ?", array_merge(array_values($data), [$id]));
    }

    /**
     * Delete a record from the table by ID.
     *
     * @param int $id
     * @return bool
     */
    public static function delete($id)
    {
        $table = static::$table;
        return static::$db->query("DELETE FROM {$table} WHERE id = ?", [$id]);
    }

    /**
     * Start a query by adding a WHERE clause.
     *
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return $this
     */
    public static function where(string $column, string $operator, $value): self
    {
        $table = static::$table;
        static::$query .= empty(static::$query)
            ? "SELECT * FROM {$table} WHERE {$column} {$operator} ?"
            : " AND {$column} {$operator} ?";
        static::$bindings[] = $value;
        return new static();
    }

    /**
     * Execute the query and fetch all results.
     *
     * @return array
     */
    public static function get(): array
    {
        $stmt = self::$db->query(static::$query, static::$bindings);
        static::resetQuery();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch a single result.
     *
     * @return array|null
     */
    public static function first(): ?array
    {
        $table = static::$table;
        if (!static::$query) {
            static::$query = "SELECT * FROM {$table}";
        }

        $stmt = static::$db->query(static::$query . " LIMIT 1", static::$bindings);
        static::resetQuery();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Fetch all records without conditions.
     *
     * @return array
     */
    public static function all(): array
    {
        $table = static::$table;
        $stmt = static::$db->query("SELECT * FROM {$table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Reset the query and bindings.
     */
    private static function resetQuery(): void
    {
        static::$query = '';
        static::$bindings = [];
    }
}