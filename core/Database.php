<?php

namespace CoreOld;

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
                self::connectDatabase();
            } catch (PDOException $e) {
                throw new \Exception("Database connection failed: " . $e->getMessage());
            }
        }
        
        return self::$connection;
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



        public static function tableExists(string $tableName): bool
    {
        try {
            $connection = self::getConnection();
            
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
            'connection' => 'mysql',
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
