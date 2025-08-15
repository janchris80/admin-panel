<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;
    private static array $config;

    public static function connect(): PDO
    {
        if (self::$connection === null) {
            try {
                $connection = self::getConnectionType();
                
                if ($connection === 'sqlite') {
                    self::connectSQLite();
                } else {
                    self::connectDatabase();
                }
                
            } catch (PDOException $e) {
                throw new \Exception("Database connection failed: " . $e->getMessage());
            }
        }
        
        return self::$connection;
    }

    private static function connectSQLite(): void
    {
        $appEnv = Env::get('APP_ENV', 'local');
        
        // Only use SQLite for local/staging environments
        if (!in_array($appEnv, ['local', 'staging'])) {
            throw new \Exception("SQLite is only allowed for local/staging environments. Current environment: $appEnv");
        }
        
        $dbPath = Env::get('DB_PATH', __DIR__ . '/../../database/app.sqlite');
        $dbDir = dirname($dbPath);
        
        // Ensure database directory exists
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
    }

    private static function connectDatabase(): void
    {
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3306');
        $database = Env::get('DB_DATABASE', 'admin_panel');
        $username = Env::get('DB_USERNAME', 'root');
        $password = Env::get('DB_PASSWORD', '');
        $charset = Env::get('DB_CHARSET', 'utf8mb4');
        
        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";
        
        self::$connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset}"
        ]);
    }

    public static function getConnection(): PDO
    {
        return self::connect();
    }

    public static function disconnect(): void
    {
        self::$connection = null;
    }

    public static function getConnectionType(): string
    {
        return Env::get('DB_CONNECTION', 'mysql');
    }

    public static function tableExists(string $tableName): bool
    {
        try {
            $connection = self::getConnection();
            $connectionType = self::getConnectionType();

            if ($connectionType === 'sqlite') {
                $stmt = $connection->prepare(
                    "SELECT name FROM sqlite_master WHERE type='table' AND name = ?"
                );
                $stmt->execute([$tableName]);
                return (bool) $stmt->fetchColumn();
            }

            // MySQL: check INFORMATION_SCHEMA against the active schema
            $stmt = $connection->prepare(
                "SELECT 1
             FROM INFORMATION_SCHEMA.TABLES
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = BINARY ?" // exact, case-sensitive match
            );
            $stmt->execute([$tableName]);
            return (bool) $stmt->fetchColumn();

        } catch (PDOException $e) {
            // Log the error so you can see what's wrong instead of silent false
            error_log('tableExists error: ' . $e->getMessage());
            return false;
        }
    }

    public static function getConfig(): array
    {
        return [
            'connection' => Env::get('DB_CONNECTION', 'mysql'),
            'host' => Env::get('DB_HOST', '127.0.0.1'),
            'port' => Env::get('DB_PORT', '3306'),
            'database' => Env::get('DB_DATABASE', 'admin_panel'),
            'username' => Env::get('DB_USERNAME', 'root'),
            'password' => Env::get('DB_PASSWORD', ''),
            'charset' => Env::get('DB_CHARSET', 'utf8mb4'),
            'collation' => Env::get('DB_COLLATION', 'utf8mb4_unicode_ci')
        ];
    }
}
