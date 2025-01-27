<?php

namespace Core;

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
        if (empty($this->query)) {
            $this->query = "SELECT * FROM {$this->table} WHERE {$column} {$operator} ?";
        } else {
            $this->query .= " AND {$column} {$operator} ?";
        }
        $this->bindings[] = $value;
        return $this;
    }

    public function get()
    {
        // Use the Database class to execute the query
        $stmt = $this->database->query($this->query, $this->bindings);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function orderBy($column, $direction = 'ASC')
    {
        $this->query .= " ORDER BY {$column} {$direction}";
        return $this;
    }

    public function limit($count)
    {
        $this->query .= " LIMIT {$count}";
        return $this;
    }
}