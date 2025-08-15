<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;
    private static string $databasePath;

    public static function connect(): PDO
    {
        if (self::$connection === null) {
            try {
                $appEnv = Env::get('APP_ENV', 'local');
                
                // Only use SQLite for local/staging environments
                if (!in_array($appEnv, ['local', 'staging'])) {
                    throw new \Exception("SQLite is only allowed for local/staging environments. Current environment: $appEnv");
                }
                
                // Get database path from environment or use default
                $dbPath = Env::get('DB_PATH', __DIR__ . '/../../database/app.sqlite');
                self::$databasePath = $dbPath;
                
                // Ensure database directory exists
                $dbDir = dirname($dbPath);
                if (!is_dir($dbDir)) {
                    mkdir($dbDir, 0755, true);
                }
                
                // Create SQLite connection
                $dsn = "sqlite:" . $dbPath;
                self::$connection = new PDO($dsn);
                
                // Set PDO attributes for better error handling
                self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                
                // Enable foreign keys
                self::$connection->exec('PRAGMA foreign_keys = ON');
                
            } catch (PDOException $e) {
                throw new \Exception("Database connection failed: " . $e->getMessage());
            }
        }
        
        return self::$connection;
    }

    public static function getConnection(): PDO
    {
        return self::connect();
    }

    public static function disconnect(): void
    {
        self::$connection = null;
    }

    public static function getDatabasePath(): string
    {
        return self::$databasePath;
    }

    public static function tableExists(string $tableName): bool
    {
        try {
            $connection = self::getConnection();
            $stmt = $connection->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$tableName'");
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            return false;
        }
    }
}
