<?php

namespace Core;

use PDO;

class QueryBuilder
{
    protected $table;         // Table name
    protected $database;      // Database instance
    protected $query = '';    // SQL query string
    protected $bindings = []; // Query bindings
    protected $wheres = [];   // WHERE clauses (strings)
    protected $orders = [];   // ORDER BY clauses
    protected $limit = null;  // LIMIT clause
    protected $offset = null; // OFFSET clause

    public function __construct($table, Database $database)
    {
        $this->table = $table;
        $this->database = $database;
    }

    /**
     * Basic WHERE: ->where('email', '=', 'admin@example.com')
     */
    public function where($column, $operator, $value)
    {
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} {$operator} ?";
        } else {
            $this->wheres[] = "{$column} {$operator} ?";
        }
        $this->bindings[] = $value;
        return $this;
    }


    /**
     * WHERE IS NULL
     */
    public function whereNull($column)
    {
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} IS NULL";
        } else {
            $this->wheres[] = "{$column} IS NULL";
        }
        return $this;
    }

    /**
     * WHERE IS NOT NULL
     */
    public function whereNotNull($column)
    {
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} IS NOT NULL";
        } else {
            $this->wheres[] = "{$column} IS NOT NULL";
        }
        return $this;
    }

    /**
     * OR WHERE condition
     */
    public function orWhere($column, $operator, $value)
    {
        $this->wheres[] = "OR {$column} {$operator} ?";
        $this->bindings[] = $value;
        return $this;
    }

    /**
     * ORDER BY clause
     */
    public function orderBy($column, $direction = 'ASC')
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $this->orders[] = "{$column} {$direction}";
        return $this;
    }

    /**
     * LIMIT
     */
    public function limit($limit)
    {
        $this->limit = (int)$limit;
        return $this;
    }

    /**
     * OFFSET
     */
    public function offset($offset)
    {
        $this->offset = (int)$offset;
        return $this;
    }

    /**
     * Build the final SELECT query string.
     */
    protected function buildQuery($select = '*')
    {
        $select = $this->parseSelect($select);
        $this->query = "SELECT {$select} FROM {$this->table}";

        // WHERE clauses
        if (!empty($this->wheres)) {
            $this->query .= " WHERE " . implode(' ', $this->wheres);
        }

        // ORDER BY
        if (!empty($this->orders)) {
            $this->query .= " ORDER BY " . implode(', ', $this->orders);
        }

        // LIMIT
        if ($this->limit !== null) {
            $this->query .= " LIMIT {$this->limit}";
        }

        // OFFSET
        if ($this->offset !== null) {
            $this->query .= " OFFSET {$this->offset}";
        }
    }

    /**
     * Execute SELECT query and return all rows as an array.
     */
    public function get($select = '*')
    {
        $this->buildQuery($select);

        $stmt = $this->database->query($this->query, $this->bindings);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Execute SELECT query and return the first row.
     */
    public function first($select = '*')
    {
        $this->limit(1);
        $this->buildQuery($select);

        $stmt = $this->database->query($this->query, $this->bindings);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * COUNT(*) rows
     */
    public function count()
    {
        $this->buildQuery('COUNT(*) as count');

        $stmt = $this->database->query($this->query, $this->bindings);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] ?? 0;
    }

    /**
     * Paginate results.
     */
    public function paginate($perPage, $currentPage = 1)
    {
        $offset = ($currentPage - 1) * $perPage;
        $this->limit($perPage)->offset($offset);

        // total count
        $total = $this->count();

        // fetch paginated data
        $data = $this->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'last_page' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * INSERT
     */
    public function insert(array $attributes)
    {
        $columns = array_keys($attributes);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO {$this->table} ("
            . implode(',', $columns)
            . ") VALUES ("
            . implode(',', $placeholders)
            . ")";

        $this->database->query($sql, array_values($attributes));
        return $this->database->pdo->lastInsertId();
    }

    /**
     * UPDATE with optional WHERE clauses.
     */
    public function update(array $attributes)
    {
        $columns = array_keys($attributes);
        $setString = implode(' = ?, ', $columns) . ' = ?';

        $this->query = "UPDATE {$this->table} SET {$setString}";

        // apply WHERE
        if (!empty($this->wheres)) {
            $this->query .= " WHERE " . implode(' ', $this->wheres);
        }

        // merge bindings: first the attribute values, then existing WHERE bindings
        $allBindings = array_merge(array_values($attributes), $this->bindings);

        $this->database->query($this->query, $allBindings);
    }

    /**
     * DELETE with optional WHERE clauses.
     */
    public function delete()
    {
        $this->query = "DELETE FROM {$this->table}";

        if (!empty($this->wheres)) {
            $this->query .= " WHERE " . implode(' ', $this->wheres);
        }

        $this->database->query($this->query, $this->bindings);
    }

    /**
     * WHERE IN
     */
    public function whereIn($column, array $values)
    {
        // column IN (?, ?, ...)
        $placeholders = implode(',', array_fill(0, count($values), '?'));
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} IN ({$placeholders})";
        } else {
            $this->wheres[] = "{$column} IN ({$placeholders})";
        }
        $this->bindings = array_merge($this->bindings, $values);
        return $this;
    }

    /**
     * WHERE NOT IN
     */
    public function whereNotIn($column, array $values)
    {
        // column NOT IN (?, ?, ...)
        $placeholders = implode(',', array_fill(0, count($values), '?'));
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} NOT IN ({$placeholders})";
        } else {
            $this->wheres[] = "{$column} NOT IN ({$placeholders})";
        }
        $this->bindings = array_merge($this->bindings, $values);
        return $this;
    }

    /**
     * WHERE BETWEEN ? AND ?
     */
    public function whereBetween($column, array $range)
    {
        // e.g. column BETWEEN ? AND ?
        if (count($range) !== 2) {
            throw new \InvalidArgumentException("whereBetween requires an array with exactly 2 elements.");
        }
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} BETWEEN ? AND ?";
        } else {
            $this->wheres[] = "{$column} BETWEEN ? AND ?";
        }
        $this->bindings[] = $range[0];
        $this->bindings[] = $range[1];
        return $this;
    }

    /**
     * WHERE NOT BETWEEN ? AND ?
     */
    public function whereNotBetween($column, array $range)
    {
        if (count($range) !== 2) {
            throw new \InvalidArgumentException("whereNotBetween requires an array with exactly 2 elements.");
        }
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$column} NOT BETWEEN ? AND ?";
        } else {
            $this->wheres[] = "{$column} NOT BETWEEN ? AND ?";
        }
        $this->bindings[] = $range[0];
        $this->bindings[] = $range[1];
        return $this;
    }

    /**
     * WHERE left operator right (no binding)
     */
    public function whereColumn($left, $operator, $right)
    {
        // "left operator right"
        if (!empty($this->wheres)) {
            $this->wheres[] = "AND {$left} {$operator} {$right}";
        } else {
            $this->wheres[] = "{$left} {$operator} {$right}";
        }
        return $this;
    }

    public function sql($select = '*')
    {
        // Build query with placeholders
        $this->buildQuery($select);
        return $this->query;
    }

    /**
     * Debug method: Return SQL with actual values inserted.
     * Not safe for production use, only for debugging logs, etc.
     */
    public function sqlWithBindings($select = '*')
    {
        // Build the query (with ? placeholders)
        $this->buildQuery($select);

        $compiled = $this->query;
        foreach ($this->bindings as $bind) {
            if (is_null($bind)) {
                $replacement = 'NULL';
            } else {
                $replacement = $this->database->pdo->quote($bind);
            }
            // Replace the first '?' with the quoted value
            $compiled = preg_replace('/\?/', $replacement, $compiled, 1);
        }
        return $compiled;
    }

    /**
     * Convert an array or string $select into a valid comma-separated string.
     * Also removes trailing commas if present.
     */
    protected function parseSelect($select): string
    {
        if (is_array($select)) {
            // e.g. ['first_name', 'password'] => "first_name,password"
            return implode(',', $select);
        }

        // If string, remove trailing commas/spaces
        return rtrim($select, ', ');
    }

}
