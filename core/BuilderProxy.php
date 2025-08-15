<?php

namespace Core;

class BuilderProxy
{
    protected $builder;
    protected $modelClass;

    public function __construct(QueryBuilder $builder, string $modelClass)
    {
        $this->builder = $builder;
        $this->modelClass = $modelClass;
    }

    public function get($select = '*')
    {
        $rows = $this->builder->get($select);
        return array_map(fn($data) => new $this->modelClass($data), $rows);
    }

    public function first($select = '*')
    {
        $row = $this->builder->first($select);
        return $row ? new $this->modelClass($row) : null;
    }

    public function count()
    {
        return $this->builder->count();
    }

//    public function where($column, $operator, $value)
//    {
//        return $this->builder->where($column, $operator, $value);
//    }

    public function paginate($perPage, $currentPage = 1)
    {
        $results = $this->builder->paginate($perPage, $currentPage);

        // Convert 'data' to an array of model instances
        $results['data'] = array_map(fn($row) => new $this->modelClass($row), $results['data']);
        return $results;
    }

    // If a method doesn't exist here, pass it to the builder.
    public function __call($method, $args)
    {
        $result = $this->builder->$method(...$args);

        // If QueryBuilder returns itself for chaining, keep returning $this proxy
        if ($result instanceof QueryBuilder) {
            return $this;
        }
        // Otherwise, return the actual result (int, array, etc.)
        return $result;
    }
}

