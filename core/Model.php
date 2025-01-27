<?php

namespace Core;

class Model
{
    protected static $table;
    protected static $database;

    public static function setDatabase(Database $database)
    {
        static::$database = $database;
    }

    public static function getDatabase()
    {
        return static::$database;
    }

    public static function query()
    {
        return new QueryBuilder(static::$table, static::$database);
    }

    public static function __callStatic($method, $parameters)
    {
        return static::query()->$method(...$parameters);
    }
}