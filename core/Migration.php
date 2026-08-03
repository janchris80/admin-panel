<?php

namespace CoreOld;

abstract class Migration
{
    protected Database $database;

    public function __construct()
    {
        $this->database = new Database();
        $this->database->connect(); // Ensure connection is established
    }

    abstract public function up(): void;
    abstract public function down(): void;

    protected function createTable(string $tableName, callable $callback): void
    {
        $connection = $this->database->getConnection(); // Use instance method

        // Start building the CREATE TABLE statement
        $columns = [];
        $callback(new TableBuilder($columns));

        $sql = "CREATE TABLE IF NOT EXISTS $tableName (" . implode(', ', $columns) . ")";
        $connection->exec($sql);
    }

    protected function dropTable(string $tableName): void
    {
        $connection = $this->database->getConnection(); // Use instance method
        $connection->exec("DROP TABLE IF EXISTS $tableName");
    }

    protected function tableExists(string $tableName): bool
    {
        return $this->database->tableExists($tableName); // Use instance method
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
        $this->columns[] = "$name INT AUTO_INCREMENT PRIMARY KEY";
        $this->lastColumn = $name;
        return $this;
    }

    public function string(string $name, int $length = 255): self
    {
        $this->columns[] = "$name VARCHAR($length) NOT NULL";
        $this->lastColumn = $name;
        return $this;
    }

    public function text(string $name): self
    {
        $this->columns[] = "$name TEXT NOT NULL";
        $this->lastColumn = $name;
        return $this;
    }

    public function integer(string $name): self
    {
        $this->columns[] = "$name INT NOT NULL";
        $this->lastColumn = $name;
        return $this;
    }

    public function boolean(string $name): self
    {
        $this->columns[] = "$name TINYINT(1) NOT NULL DEFAULT 0";
        $this->lastColumn = $name;
        return $this;
    }

    public function timestamp(string $name, bool $useCurrent = false, bool $onUpdateCurrent = false): self
    {
        $col = "$name TIMESTAMP";
        if ($useCurrent) {
            $col .= " DEFAULT CURRENT_TIMESTAMP";
        }
        if ($onUpdateCurrent) {
            // MySQL: DEFAULT must exist before ON UPDATE; add DEFAULT CURRENT_TIMESTAMP if none
            if (!$useCurrent) {
                $col .= " DEFAULT CURRENT_TIMESTAMP";
            }
            $col .= " ON UPDATE CURRENT_TIMESTAMP";
        }
        $this->columns[] = $col;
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

    public function unique($columns = null): self
    {
        if ($columns === null) {
            // Single column unique constraint on last column
            if ($this->lastColumn !== null) {
                $lastIndex = count($this->columns) - 1;
                if ($lastIndex >= 0) {
                    $this->columns[$lastIndex] .= " UNIQUE";
                }
            }
        } else {
            // Composite unique constraint
            if (is_array($columns)) {
                $columnList = implode(', ', $columns);
                $constraintName = 'unique_' . implode('_', $columns);
                $this->columns[] = "UNIQUE KEY $constraintName ($columnList)";
            } else {
                // Single column unique constraint by name
                $this->columns[] = "UNIQUE KEY unique_$columns ($columns)";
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
                // Handle different value types properly
                if ($value === null) {
                    $defaultValue = "NULL";
                } elseif (is_string($value)) {
                    $defaultValue = "'" . addslashes($value) . "'";
                } elseif (is_bool($value)) {
                    $defaultValue = $value ? '1' : '0';
                } else {
                    $defaultValue = $value;
                }

                // Remove existing default if present, then add new one
                $this->columns[$lastIndex] = preg_replace('/\s+DEFAULT\s+[^,\s]+/', '', $this->columns[$lastIndex]);
                $this->columns[$lastIndex] .= " DEFAULT $defaultValue";
            }
        }
        return $this;
    }

    public function foreignKey(string $referencedTable, string $referencedColumn = 'id'): self
    {
        if ($this->lastColumn !== null) {
            $lastIndex = count($this->columns) - 1;
            if ($lastIndex >= 0) {
                $this->columns[$lastIndex] .= ", FOREIGN KEY ({$this->lastColumn}) REFERENCES {$referencedTable}({$referencedColumn}) ON DELETE CASCADE";
            }
        }
        return $this;
    }

    public function index(): self
    {
        if ($this->lastColumn !== null) {
            $lastIndex = count($this->columns) - 1;
            if ($lastIndex >= 0) {
                $this->columns[] = "INDEX idx_{$this->lastColumn} ({$this->lastColumn})";
            }
        }
        return $this;
    }

    public function timestamps(): self
    {
        $this->timestamp('created_at', true);
        $this->timestamp('updated_at', true, true);
        return $this;
    }

    public function softDeletes(string $name = 'deleted_at'): self
    {
        $this->columns[] = "$name TIMESTAMP NULL DEFAULT NULL";
        $this->lastColumn = $name;
        return $this;
    }

    public function datetime(string $name): self
    {
        $this->columns[] = "$name DATETIME";
        $this->lastColumn = $name;
        return $this;
    }
}