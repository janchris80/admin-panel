<?php

namespace Core;

abstract class Model
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $attributes = [];

    public function __construct(array $attributes = [])
    {
        $this->attributes = $attributes;
    }

    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    public function toArray(): array
    {
        return array_diff_key($this->attributes, array_flip($this->hidden));
    }

    public static function query(): QueryBuilder
    {
        $instance = new static();
        return new QueryBuilder($instance->table);
    }

    public static function all(): array
    {
        $results = static::query()->get();
        $models = [];
        
        foreach ($results as $result) {
            $models[] = new static($result);
        }
        
        return $models;
    }

    public static function find(int $id)
    {
        $result = static::query()->where('id', '=', $id)->first();
        return $result ? new static($result) : null;
    }

    public static function where(string $column, string $operator, $value): QueryBuilder
    {
        return static::query()->where($column, $operator, $value);
    }

    public static function create(array $data)
    {
        $instance = new static();
        $fillableData = array_intersect_key($data, array_flip($instance->fillable));
        
        $id = static::query()->insert($fillableData);
        return static::find($id);
    }

    public function update(array $data): bool
    {
        $fillableData = array_intersect_key($data, array_flip($this->fillable));
        
        $query = static::query()->where($this->primaryKey, '=', $this->attributes[$this->primaryKey]);
        $affected = $query->update($fillableData);
        
        if ($affected > 0) {
            $this->attributes = array_merge($this->attributes, $fillableData);
            return true;
        }
        
        return false;
    }

    public function delete(): bool
    {
        $query = static::query()->where($this->primaryKey, '=', $this->attributes[$this->primaryKey]);
        return $query->delete() > 0;
    }

    public function save(): bool
    {
        if (isset($this->attributes[$this->primaryKey])) {
            return $this->update($this->attributes);
        } else {
            $instance = static::create($this->attributes);
            if ($instance) {
                $this->attributes = $instance->attributes;
                return true;
            }
            return false;
        }
    }
}
