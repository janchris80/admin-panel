<?php

namespace Core;

abstract class Migration
{
    protected Database $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    abstract public function up(): void;
    abstract public function down(): void;

    protected function createTable(string $tableName, callable $callback): void
    {
        $connection = Database::getConnection();
        
        // Start building the CREATE TABLE statement
        $columns = [];
        $callback(new TableBuilder($columns));
        
        $sql = "CREATE TABLE IF NOT EXISTS $tableName (" . implode(', ', $columns) . ")";
        $connection->exec($sql);
    }

    protected function dropTable(string $tableName): void
    {
        $connection = Database::getConnection();
        $connection->exec("DROP TABLE IF EXISTS $tableName");
    }

    protected function tableExists(string $tableName): bool
    {
        return Database::tableExists($tableName);
    }
}

class TableBuilder
{
    private array $columns;
    private ?string $lastColumn = null;

    public function __construct(array &$columns)
    {
        $this->columns = &$columns;
    }

    public function id(string $name = 'id'): self
    {
        $connection = Database::getConnectionType();
        if ($connection === 'sqlite') {
            $this->columns[] = "$name INTEGER PRIMARY KEY AUTOINCREMENT";
        } else {
            $this->columns[] = "$name INT AUTO_INCREMENT PRIMARY KEY";
        }
        $this->lastColumn = $name;
        return $this;
    }

    public function string(string $name, int $length = 255): self
    {
        $this->columns[] = "$name VARCHAR($length)";
        $this->lastColumn = $name;
        return $this;
    }

    public function text(string $name): self
    {
        $this->columns[] = "$name TEXT";
        $this->lastColumn = $name;
        return $this;
    }

    public function integer(string $name): self
    {
        $this->columns[] = "$name INTEGER";
        $this->lastColumn = $name;
        return $this;
    }

    public function boolean(string $name): self
    {
        $connection = Database::getConnectionType();
        if ($connection === 'sqlite') {
            $this->columns[] = "$name BOOLEAN";
        } else {
            $this->columns[] = "$name TINYINT(1)";
        }
        $this->lastColumn = $name;
        return $this;
    }

    public function timestamp(string $name): self
    {
        $this->columns[] = "$name TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
        $this->lastColumn = $name;
        return $this;
    }

    public function nullable(): self
    {
        if ($this->lastColumn !== null) {
            // Find the last column and make it nullable
            $lastIndex = count($this->columns) - 1;
            if ($lastIndex >= 0) {
                $this->columns[$lastIndex] = str_replace(' NOT NULL', '', $this->columns[$lastIndex]);
            }
        }
        return $this;
    }

    public function unique(): self
    {
        if ($this->lastColumn !== null) {
            // Find the last column and add unique constraint
            $lastIndex = count($this->columns) - 1;
            if ($lastIndex >= 0) {
                $this->columns[$lastIndex] .= " UNIQUE";
            }
        }
        return $this;
    }

    public function default($value): self
    {
        if ($this->lastColumn !== null) {
            // Find the last column and add default value
            $lastIndex = count($this->columns) - 1;
            if ($lastIndex >= 0) {
                $defaultValue = is_string($value) ? "'$value'" : $value;
                $this->columns[$lastIndex] .= " DEFAULT $defaultValue";
            }
        }
        return $this;
    }
}
