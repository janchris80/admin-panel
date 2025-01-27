<?php

namespace Core;

class Model
{
    protected static $table; // The table name
    protected static $database; // Singleton Database instance
    protected array $attributes = []; // Store dynamic properties here

    public static function getDatabase()
    {
        if (static::$database === null) {
            static::$database = Database::getInstance();
        }
        return static::$database;
    }

    public static function query(): QueryBuilder
    {
        return new QueryBuilder(static::$table, static::getDatabase());
    }

    public static function all(): array
    {
        return static::query()->get();
    }

    public static function find($id)
    {
        return static::query()->where('id', '=', $id)->get()[0] ?? null;
    }

    public static function where($column, $operator, $value)
    {
        // Call the query builder directly for "where"
        return static::query()->where($column, $operator, $value);
    }

    public static function validate(array $data): array
    {
        $database = static::getDatabase();
        $schema = $database->getTableSchema(static::$table);
        $errors = [];

        foreach ($data as $key => $value) {
            if (!isset($schema[$key])) {
                $errors[] = "Unknown column: {$key}";
                continue;
            }

            $column = $schema[$key];
            $type = $column['type'];

            // ENUM validation
            if (str_contains($type, 'enum')) {
                preg_match("/enum\((.+)\)/", $type, $matches);
                $enumValues = str_getcsv($matches[1], ',', "'");
                if (!in_array($value, $enumValues)) {
                    $errors[] = "Invalid value for {$key}. Allowed: " . implode(', ', $enumValues);
                }
            }

            // VARCHAR length validation
            if (preg_match("/varchar\((\d+)\)/", $type, $matches)) {
                $maxLength = (int)$matches[1];
                if (strlen($value) > $maxLength) {
                    $errors[] = "Value for {$key} exceeds maximum length of {$maxLength}";
                }
            }

            // INT/DECIMAL validation
            if (preg_match("/(int|decimal)/", $type) && !is_numeric($value)) {
                $errors[] = "{$key} must be a numeric value.";
            }

            // NOT NULL constraint
            if (!$column['null'] && is_null($value)) {
                $errors[] = "{$key} cannot be null.";
            }
        }

        return $errors;
    }

    public static function create(array $data)
    {
        $errors = static::validate($data);
        if (!empty($errors)) {
            throw new \Exception(implode("\n", $errors));
        }

        $keys = implode(',', array_keys($data));
        $placeholders = implode(',', array_fill(0, count($data), '?'));
        $values = array_values($data);

        $query = "INSERT INTO " . static::$table . " ({$keys}) VALUES ({$placeholders})";
        static::getDatabase()->query($query, $values);

        return static::getDatabase()->pdo->lastInsertId();
    }

    public static function update($id, array $data)
    {
        $errors = static::validate($data);
        if (!empty($errors)) {
            throw new \Exception(implode("\n", $errors));
        }

        $columns = implode(' = ?, ', array_keys($data)) . ' = ?';
        $values = array_values($data);
        $values[] = $id;

        $query = "UPDATE " . static::$table . " SET {$columns} WHERE id = ?";
        return static::getDatabase()->query($query, $values);
    }

    public static function delete($id)
    {
        $query = "DELETE FROM " . static::$table . " WHERE id = ?";
        return static::getDatabase()->query($query, [$id]);
    }

    public function __get($name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set($name, $value)
    {
        $this->attributes[$name] = $value;
    }
}
