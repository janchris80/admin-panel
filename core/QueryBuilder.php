<?php

namespace Core;

use PDO;

class QueryBuilder
{
    protected $table;
    protected $query = '';
    protected $bindings = [];
    protected $database;

    public function __construct($table, Database $database)
    {
        $this->table = $table;
        $this->database = $database;
    }

    public function where($column, $operator, $value)
    {
        $this->query .= empty($this->query)
            ? "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?"
            : " AND {$column} {$operator} ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function get()
    {
        // If no query has been set, create a default SELECT query
        if (empty($this->query)) {
            $this->query = "SELECT * FROM {$this->table}";
        }

        $stmt = $this->database->query($this->query, $this->bindings);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first()
    {
        $this->query .= " LIMIT 1";
        $stmt = $this->database->query($this->query, $this->bindings);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function orWhere($column, $operator, $value)
    {
        // If it's the first condition, we should skip the "AND" and use "WHERE"
        $this->query .= empty($this->query)
            ? "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?"
            : " OR {$column} {$operator} ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function join($table, $first, $operator, $second, $type = 'INNER')
    {
        $this->query .= " {$type} JOIN {$table} ON {$first} {$operator} {$second}";
        return $this;
    }

}
