<?php

namespace AppOld\Models;

use CoreOld\Model;

class DbServer extends Model
{
    const TYPE_MYSQL = 'mysql';
    const TYPE_POSTGRESQL = 'postgresql';

    // Database type constants
    const TYPE_MONGODB = 'mongodb';
    const TYPE_REDIS = 'redis';
    const TYPE_SQLITE = 'sqlite';
    const TYPE_MARIADB = 'mariadb';
    const TYPE_ORACLE = 'oracle';
    const TYPE_MSSQL = 'mssql';
    const STATUS_ONLINE = 'online';
    const STATUS_OFFLINE = 'offline';

    // Status constants
    const STATUS_MAINTENANCE = 'maintenance';
    const STATUS_ERROR = 'error';
    const ENV_PRODUCTION = 'production';
    const ENV_STAGING = 'staging';

    // Environment constants
    const ENV_DEVELOPMENT = 'development';
    const ENV_TESTING = 'testing';
    const INTEGRITY_OK = 'ok';
    const INTEGRITY_WARNING = 'warning';

    // Integrity status constants
    const INTEGRITY_ERROR = 'error';
    const INTEGRITY_UNKNOWN = 'unknown';
    protected string $table = 'old_db_servers';
    protected array $fillable = [
        'name',
        'host',
        'port',
        'db_type',
        'status',
        'environment',
        'username',
        'password',
        'database_name',
        'connection_string',
        'ssl_config',
        'physical_server_id',
        'version',
        'engine',
        'character_set',
        'timezone',
        'max_connections',
        'data_directory',
        'allocated_storage_gb',
        'used_storage_gb',
        'last_ping',
        'last_backup',
        'backup_schedule',
        'health_metrics',
        'integrity_check_enabled',
        'last_integrity_check',
        'integrity_status',
        'integrity_config',
        'ssl_enabled',
        'backup_enabled',
        'allowed_ips',
        'description',
        'notes',
        'tags'
    ];

    /**
     * Get default ports for database types
     */
    public static function getDefaultPorts(): array
    {
        return [
            self::TYPE_MYSQL => 3306,
            self::TYPE_POSTGRESQL => 5432,
            self::TYPE_MONGODB => 27017,
            self::TYPE_REDIS => 6379,
            self::TYPE_SQLITE => null,
            self::TYPE_MARIADB => 3306,
            self::TYPE_ORACLE => 1521,
            self::TYPE_MSSQL => 1433
        ];
    }

    /**
     * Get database servers by physical server
     */
    public static function getByPhysicalServer(int $serverId): array
    {
        return static::query()
            ->where('physical_server_id', '=', $serverId)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get database servers by type
     */
    public static function getByType(string $type): array
    {
        return static::query()
            ->where('db_type', '=', $type)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get database servers by status
     */
    public static function getByStatus(string $status): array
    {
        return static::query()
            ->where('status', '=', $status)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get database servers by environment
     */
    public static function getByEnvironment(string $environment): array
    {
        return static::query()
            ->where('environment', '=', $environment)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get database servers needing attention
     */
    public static function getNeedingAttention(): array
    {
        return static::query()
            ->where(function ($query) {
                $query->where('status', '=', self::STATUS_ERROR)
                    ->orWhere('integrity_status', '=', self::INTEGRITY_ERROR)
                    ->orWhere('integrity_status', '=', self::INTEGRITY_WARNING);
            })
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get database server dashboard stats
     */
    public static function getDashboardStats(): array
    {
        // Total database servers
        $total = static::query()->whereNull('deleted_at')->count();

        // Online database servers
        $online = static::query()->where('status', '=', self::STATUS_ONLINE)->whereNull('deleted_at')->count();

        // Offline database servers
        $offline = static::query()->where('status', '=', self::STATUS_OFFLINE)->whereNull('deleted_at')->count();

        // Error database servers
        $error = static::query()->where('status', '=', self::STATUS_ERROR)->whereNull('deleted_at')->count();

        // Database servers with integrity issues
        $integrityIssues = static::query()
            ->whereIn('integrity_status', [self::INTEGRITY_ERROR, self::INTEGRITY_WARNING])
            ->whereNull('deleted_at')
            ->count();

        // By type
        $byType = [];
        foreach (self::getDbTypes() as $type => $label) {
            $byType[$type] = static::query()->where('db_type', '=', $type)->whereNull('deleted_at')->count();
        }

        // By environment
        $byEnvironment = [];
        foreach (self::getEnvironmentOptions() as $env => $label) {
            $byEnvironment[$env] = static::query()->where('environment', '=', $env)->whereNull('deleted_at')->count();
        }

        return [
            'total' => $total,
            'online' => $online,
            'offline' => $offline,
            'error' => $error,
            'integrity_issues' => $integrityIssues,
            'by_type' => $byType,
            'by_environment' => $byEnvironment
        ];
    }

    /**
     * Get all database types
     */
    public static function getDbTypes(): array
    {
        return [
            self::TYPE_MYSQL => 'MySQL',
            self::TYPE_POSTGRESQL => 'PostgreSQL',
            self::TYPE_MONGODB => 'MongoDB',
            self::TYPE_REDIS => 'Redis',
            self::TYPE_SQLITE => 'SQLite',
            self::TYPE_MARIADB => 'MariaDB',
            self::TYPE_ORACLE => 'Oracle',
            self::TYPE_MSSQL => 'SQL Server'
        ];
    }

    /**
     * Get all environment options
     */
    public static function getEnvironmentOptions(): array
    {
        return [
            self::ENV_PRODUCTION => 'Production',
            self::ENV_STAGING => 'Staging',
            self::ENV_DEVELOPMENT => 'Development',
            self::ENV_TESTING => 'Testing'
        ];
    }

    /**
     * Get the physical server this database server belongs to
     */
    public function getPhysicalServer(): ?Server
    {
        if (!$this->physical_server_id) {
            return null;
        }
        return Server::find($this->physical_server_id);
    }

    /**
     * Update database server status
     */
    public function updateStatus(string $status): bool
    {
        if (!in_array($status, array_keys(self::getStatusOptions()))) {
            return false;
        }

        return $this->update([
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get all status options
     */
    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_ONLINE => 'Online',
            self::STATUS_OFFLINE => 'Offline',
            self::STATUS_MAINTENANCE => 'Maintenance',
            self::STATUS_ERROR => 'Error'
        ];
    }

    /**
     * Update integrity status
     */
    public function updateIntegrityStatus(string $status): bool
    {
        if (!in_array($status, array_keys(self::getIntegrityStatusOptions()))) {
            return false;
        }

        return $this->update([
            'integrity_status' => $status,
            'last_integrity_check' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get integrity status options
     */
    public static function getIntegrityStatusOptions(): array
    {
        return [
            self::INTEGRITY_OK => 'OK',
            self::INTEGRITY_WARNING => 'Warning',
            self::INTEGRITY_ERROR => 'Error',
            self::INTEGRITY_UNKNOWN => 'Unknown'
        ];
    }

    /**
     * Update last ping time
     */
    public function updateLastPing(): bool
    {
        return $this->update([
            'last_ping' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Update last backup time
     */
    public function updateLastBackup(): bool
    {
        return $this->update([
            'last_backup' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get SSL config as array
     */
    public function getSslConfigArray(): array
    {
        if (empty($this->ssl_config)) {
            return [];
        }

        $config = json_decode($this->ssl_config, true);
        return is_array($config) ? $config : [];
    }

    /**
     * Set SSL config
     */
    public function setSslConfig(array $config): bool
    {
        return $this->update([
            'ssl_config' => json_encode($config),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get backup schedule as array
     */
    public function getBackupScheduleArray(): array
    {
        if (empty($this->backup_schedule)) {
            return [];
        }

        $schedule = json_decode($this->backup_schedule, true);
        return is_array($schedule) ? $schedule : [];
    }

    /**
     * Set backup schedule
     */
    public function setBackupSchedule(array $schedule): bool
    {
        return $this->update([
            'backup_schedule' => json_encode($schedule),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get health metrics as array
     */
    public function getHealthMetricsArray(): array
    {
        if (empty($this->health_metrics)) {
            return [];
        }

        $metrics = json_decode($this->health_metrics, true);
        return is_array($metrics) ? $metrics : [];
    }

    /**
     * Set health metrics
     */
    public function setHealthMetrics(array $metrics): bool
    {
        return $this->update([
            'health_metrics' => json_encode($metrics),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get integrity config as array
     */
    public function getIntegrityConfigArray(): array
    {
        if (empty($this->integrity_config)) {
            return [];
        }

        $config = json_decode($this->integrity_config, true);
        return is_array($config) ? $config : [];
    }

    /**
     * Set integrity config
     */
    public function setIntegrityConfig(array $config): bool
    {
        return $this->update([
            'integrity_config' => json_encode($config),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get allowed IPs as array
     */
    public function getAllowedIpsArray(): array
    {
        if (empty($this->allowed_ips)) {
            return [];
        }

        $ips = json_decode($this->allowed_ips, true);
        return is_array($ips) ? $ips : [];
    }

    /**
     * Set allowed IPs
     */
    public function setAllowedIps(array $ips): bool
    {
        return $this->update([
            'allowed_ips' => json_encode($ips),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get tags as array
     */
    public function getTagsArray(): array
    {
        if (empty($this->tags)) {
            return [];
        }

        $tags = json_decode($this->tags, true);
        return is_array($tags) ? $tags : [];
    }

    /**
     * Set tags
     */
    public function setTags(array $tags): bool
    {
        return $this->update([
            'tags' => json_encode($tags),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Test database connection
     */
    public function testConnection(): bool
    {
        try {
            // This is a basic implementation - you'd extend this based on database type
            if (in_array($this->db_type, [self::TYPE_MYSQL, self::TYPE_MARIADB, self::TYPE_POSTGRESQL])) {
                $dsn = $this->getConnectionString();
                $pdo = new \PDO($dsn, $this->username, $this->password, [
                    \PDO::ATTR_TIMEOUT => 5,
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
                ]);
                $pdo = null; // Close connection
                return true;
            }

            // For other database types, implement specific connection logic
            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get connection string for this database
     */
    public function getConnectionString(): string
    {
        if (!empty($this->connection_string)) {
            return $this->connection_string;
        }

        // Generate basic connection string based on type
        switch ($this->db_type) {
            case self::TYPE_MYSQL:
            case self::TYPE_MARIADB:
                return "mysql:host={$this->host};port={$this->port};dbname={$this->database_name}";

            case self::TYPE_POSTGRESQL:
                return "pgsql:host={$this->host};port={$this->port};dbname={$this->database_name}";

            case self::TYPE_SQLITE:
                return "sqlite:{$this->database_name}";

            case self::TYPE_MSSQL:
                return "sqlsrv:Server={$this->host},{$this->port};Database={$this->database_name}";

            default:
                return "{$this->host}:{$this->port}";
        }
    }

    /**
     * Get storage usage percentage
     */
    public function getStorageUsagePercentage(): float
    {
        if (!$this->allocated_storage_gb || !$this->used_storage_gb) {
            return 0.0;
        }

        return round(($this->used_storage_gb / $this->allocated_storage_gb) * 100, 2);
    }

    /**
     * Check if backup is overdue
     */
    public function isBackupOverdue(int $hourThreshold = 24): bool
    {
        if (!$this->backup_enabled || !$this->last_backup) {
            return true;
        }

        $lastBackupTime = strtotime($this->last_backup);
        $thresholdTime = time() - ($hourThreshold * 3600);

        return $lastBackupTime < $thresholdTime;
    }
}