<?php

namespace Core;

class Config
{
    protected static $config;

    public static function load($file)
    {
        self::$config = include($file);
    }

    public static function get($key, $default = null)
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $key) {
            if (!isset($value[$key])) {
                return $default;
            }
            $value = $value[$key];
        }

        return $value;
    }
}
