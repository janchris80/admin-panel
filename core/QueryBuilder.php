<?php

namespace CoreOld;

use PDO;

class QueryBuilder
{
    private PDO $connection;
    private string $table;
    private array $select = ['*'];
    private array $where = [];
    private array $params = [];
    private string $orderBy = '';
    private int $limit = 0;
    private int $offset = 0;

    private ?string $modelClass = null;
    private bool $returnModels = false;

    public function __construct(string $table, ?string $modelClass = null)
    {
        $this->connection = Database::getConnection();
        $this->table = $table;
        $this->modelClass = $modelClass;
        $this->returnModels = $modelClass !== null;
    }

    public function asArray(): self
    {
        $this->returnModels = false;
        return $this;
    }

    public function asModels(): self
    {
        if ($this->modelClass === null) {
            throw new \RuntimeException('No model class bound to this query.');
        }
        $this->returnModels = true;
        return $this;
    }

    public function select(array $columns = ['*']): self
    {
        $this->select = $columns;
        return $this;
    }

    public function where(string $column, string $operator, $value): self
    {
        // Handle IS NULL and IS NOT NULL cases
        if (strtoupper($operator) === 'IS' && $value === null) {
            $this->where[] = "$column IS NULL";
        } elseif (strtoupper($operator) === 'IS NOT' && $value === null) {
            $this->where[] = "$column IS NOT NULL";
        } elseif (strtoupper($operator) === 'IS' && $value !== null) {
            // Handle IS with non-null values (treat as equals)
            $this->where[] = "$column = ?";
            $this->params[] = $value;
        } else {
            // Normal parameterized query
            $this->where[] = "$column $operator ?";
            $this->params[] = $value;
        }
        return $this;
    }

    public function whereNull(string $column): self
    {
        $this->where[] = "$column IS NULL";
        return $this;
    }

    public function whereNotNull(string $column): self
    {
        $this->where[] = "$column IS NOT NULL";
        return $this;
    }

    public function whereIn(string $column, array $values): self
    {
        $placeholders = str_repeat('?,', count($values) - 1) . '?';
        $this->where[] = "$column IN ($placeholders)";
        $this->params = array_merge($this->params, $values);
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy = "ORDER BY $column $direction";
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function get(): array
    {
        $sql = $this->buildSelectQuery();
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($this->params);
        $rows = $stmt->fetchAll(); // associative arrays

        if ($this->returnModels && $this->modelClass) {
            $class = $this->modelClass;
            return array_map(fn($row) => new $class($row), $rows);
        }

        return $rows; // raw arrays
    }

    public function first()
    {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }

    public function count(): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";

        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($this->params);
        $result = $stmt->fetch();
        return (int)$result['count'];
    }

    public function insert(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(array_values($data));

        return (int)$this->connection->lastInsertId();
    }

    public function update(array $data): int
    {
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "$column = ?";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $set);

        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute(array_merge(array_values($data), $this->params));

        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}";

        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($this->params);

        return $stmt->rowCount();
    }

    private function buildSelectQuery(): string
    {
        $sql = "SELECT " . implode(', ', $this->select) . " FROM {$this->table}";

        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(' AND ', $this->where);
        }

        if ($this->orderBy) {
            $sql .= " " . $this->orderBy;
        }

        if ($this->limit > 0) {
            $sql .= " LIMIT {$this->limit}";

            if ($this->offset > 0) {
                $sql .= " OFFSET {$this->offset}";
            }
        }

        return $sql;
    }

    public function raw(string $sql, array $params = []): array
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}