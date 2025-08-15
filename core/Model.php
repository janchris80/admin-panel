<?php

namespace Core;

abstract class Model
{
    protected static $table;        // The database table
    protected static $timestamps = false; // By default, false
    protected static $softDelete = false;
    protected static $hidden = [];  // Hidden attributes
    protected static $visible = []; // Explicitly visible attributes
    protected static $casts = [];   // Attribute casting

    protected $attributes = [];     // Current attribute values
    protected $original = [];       // Original attribute values

    public function __construct(array $attributes = [])
    {
        // Populate the model
        $this->fill($attributes);
    }

    /**
     * Provide a single place to create a fresh QueryBuilder.
     * This is typically used by Model::query().
     */
    protected static function newQueryBuilder(): QueryBuilder
    {
        return new QueryBuilder(static::$table, static::getDatabase());
    }

    /**
     * Return a "BuilderProxy" object that wraps our QueryBuilder
     * and automatically converts raw rows into model instances.
     *
     * If softDelete => automatically adds ->whereNull('deleted_at').
     */
    public static function query(): BuilderProxy
    {
        $qb = static::newQueryBuilder();
        if (static::$softDelete) {
            $qb->whereNull('deleted_at');
        }

        // Wrap in BuilderProxy so calls like ->get() return model instances
        return new BuilderProxy($qb, static::class);
    }

    /**
     * Shortcut for: Model::query()->where(...)
     * Note: each static call is a NEW builder.
     * If you want to chain multiple calls, do them on the same instance:
     *   Model::query()->where(...)->orWhere(...)->get();
     */
    public static function where($column, $operator = '=', $value = null)
    {
        return static::query()->where($column, $operator, $value);
    }

    public static function orWhere($column, $operator = '=', $value = null)
    {
        return static::query()->orWhere($column, $operator, $value);
    }

    public static function whereNull($column)
    {
        return static::query()->whereNull($column);
    }

    // Similarly if you want "orWhereNull", "orderBy", etc.:
    public static function orderBy($column, $direction = 'ASC')
    {
        return static::query()->orderBy($column, $direction);
    }

    /**
     * Return the shared Database instance.
     */
    public static function getDatabase(): Database
    {
        return Database::getInstance();
    }

    // -------------------------------
    //  "All" and "Find" Methods
    // -------------------------------

    /**
     * Fetch all records as a Collection of model instances.
     */
    public static function all(): Collection
    {
        // If BuilderProxy already returns model objects:
        $results = static::query()->get();   // An array of User objects
        return new Collection($results);     // No need to call new static(...)
    }

    /**
     * Find a single record by ID.
     */

    public static function find($id): ?self
    {
        return static::query()->where('id', '=', $id)->first();
    }

    /**
     * Fetch the first record (no conditions).
     */
    public static function first()
    {
        return static::query()->first();
    }

    // -------------------------------
    //  CREATE / SAVE / UPDATE / DELETE
    // -------------------------------

    /**
     * Create a new record and return the model instance.
     */
    public static function create(array $attributes): self
    {
        $model = new static($attributes);
        $model->save(); // Will insert, because there's no 'id' yet
        return $model;
    }

    /**
     * Insert if new, or update if existing.
     */
    public function save(): self
    {
        if (isset($this->attributes['id'])) {
            $this->performUpdate();
        } else {
            $this->performInsert();
        }
        return $this;
    }

    /**
     * Delete this record (hard or soft).
     */
    public function delete(): bool
    {
        if (!isset($this->attributes['id'])) {
            // No primary key => cannot delete
            return false;
        }

        // If soft deletes are enabled, just update deleted_at
        if (static::$softDelete) {
            $this->attributes['deleted_at'] = date('Y-m-d H:i:s');
            $this->save(); // => calls performUpdate()
        } else {
            // Hard delete
            $id = $this->attributes['id'];
            $sql = "DELETE FROM " . static::$table . " WHERE id = ?";
            static::getDatabase()->query($sql, [$id]);
        }
        return true;
    }

    /**
     * Perform the INSERT logic (if new).
     */
    protected function performInsert()
    {
        $db = static::getDatabase();

        // If timestamps are on, fill created_at / updated_at
        if (static::$timestamps) {
            $now = date('Y-m-d H:i:s');
            $this->attributes['created_at'] ??= $now;
            $this->attributes['updated_at'] ??= $now;
        }

        $columns = array_keys($this->attributes);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO " . static::$table
            . " (" . implode(',', $columns) . ")"
            . " VALUES (" . implode(',', $placeholders) . ")";

        $db->query($sql, array_values($this->attributes));

        // Set the ID
        $this->attributes['id'] = $db->pdo->lastInsertId();
    }

    /**
     * Perform the UPDATE logic (if existing).
     */
    protected function performUpdate()
    {
        $db = static::getDatabase();

        if (!isset($this->attributes['id'])) {
            // Edge case: no ID => cannot update
            return;
        }

        // If timestamps are on, update 'updated_at'
        if (static::$timestamps) {
            $this->attributes['updated_at'] = date('Y-m-d H:i:s');
        }

        // Exclude 'id' from the update set
        $id = $this->attributes['id'];
        $columns = array_filter(array_keys($this->attributes), fn($col) => $col !== 'id');

        // e.g. "col1 = ?, col2 = ?, ..."
        $setString = implode(' = ?, ', $columns) . ' = ?';

        $sql = "UPDATE " . static::$table
            . " SET {$setString}"
            . " WHERE id = ?";

        // Collect values
        $values = [];
        foreach ($columns as $col) {
            $values[] = $this->attributes[$col];
        }
        $values[] = $id; // last param => "WHERE id = ?"

        $db->query($sql, $values);
    }

    // -------------------------------
    //  FILL & CAST
    // -------------------------------

    /**
     * Fill attributes. Applies casts if defined.
     */
    public function fill(array $attributes)
    {
        if (empty($this->original)) {
            $this->original = $attributes; // Optionally track original data
        }

        foreach ($attributes as $key => $value) {
            $this->attributes[$key] = $this->castAttribute($key, $value);
        }
        return $this;
    }

    /**
     * Convert this model to an array,
     * removing hidden fields and applying visible (if set).
     */
//    public function toArray(): array
//    {
//        $data = $this->attributes;
//
//        // Remove hidden
//        foreach (static::$hidden as $field) {
//            unset($data[$field]);
//        }
//
//        // If $visible is set, only keep those keys
//        if (!empty(static::$visible)) {
//            $data = array_filter($data, fn($key) => in_array($key, static::$visible), ARRAY_FILTER_USE_KEY);
//        }
//
//        return $data;
//    }

    /**
     * Casting logic: 'int', 'float', 'bool', 'array', 'json'.
     */
    protected function castAttribute($key, $value)
    {
        if (!isset(static::$casts[$key])) {
            return $value;
        }

        switch (static::$casts[$key]) {
            case 'int':
                return (int)$value;
            case 'float':
                return (float)$value;
            case 'bool':
                return (bool)$value;
            case 'array': // decode as array
                return json_decode($value, true) ?? [];
            case 'json':
                return json_decode($value, true);
            default:
                return $value;
        }
    }

    // -------------------------------
    //  MAGIC GET/SET
    // -------------------------------
    public function __get($key)
    {
        // e.g. getFooAttribute()
        $method = 'get' . ucfirst($key) . 'Attribute';
        if (method_exists($this, $method)) {
            return $this->{$method}();
        }
        return $this->attributes[$key] ?? null;
    }

    public function __set($key, $value)
    {
        // cast on assignment
        $this->attributes[$key] = $this->castAttribute($key, $value);
    }

    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }
}
