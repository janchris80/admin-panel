<?php

namespace AppOld\Models;

use CoreOld\Model;

class System extends Model
{
    const TYPE_APPLICATION = 'application';
    const TYPE_SERVICE = 'service';

    // Type constants
    const TYPE_WEBSITE = 'website';
    const TYPE_API = 'api';
    const TYPE_DATABASE = 'database';
    const TYPE_SCRIPT = 'script';
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    // Status constants
    const STATUS_MAINTENANCE = 'maintenance';
    const STATUS_ERROR = 'error';
    const ENV_PRODUCTION = 'production';
    const ENV_STAGING = 'staging';

    // Environment constants
    const ENV_DEVELOPMENT = 'development';
    const ENV_TESTING = 'testing';
    const INTEGRITY_OK = 'ok';
    const INTEGRITY_CHANGED = 'changed';

    // Integrity status constants
    const INTEGRITY_ERROR = 'error';
    const INTEGRITY_UNKNOWN = 'unknown';
    protected string $table = 'old_systems';
    protected array $fillable = [
        'server_id',
        'name',
        'type',
        'directory_path',
        'status',
        'environment',
        'version',
        'framework',
        'language',
        'port',
        'url',
        'config_files',
        'startup_command',
        'health_check_url',
        'enable_integrity_check',
        'watch_directories',
        'exclude_patterns',
        'last_integrity_check',
        'integrity_status',
        'is_source',
        'is_target',
        'source_system_id',
        'description',
        'notes',
        'tags'
    ];

    /**
     * Get systems by server
     */
    public static function getByServer(int $serverId): array
    {
        return static::query()
            ->where('server_id', '=', $serverId)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get systems by type
     */
    public static function getByType(string $type): array
    {
        return static::query()
            ->where('type', '=', $type)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get systems by status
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
     * Get systems by environment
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
     * Get source systems
     */
    public static function getSourceSystems(): array
    {
        return static::query()
            ->where('is_source', '=', true)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get target systems
     */
    public static function getTargetSystems(): array
    {
        return static::query()
            ->where('is_target', '=', true)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get systems needing attention (error status or integrity issues)
     */
    public static function getNeedingAttention(): array
    {
        return static::query()
            ->where(function ($query) {
                $query->where('status', '=', self::STATUS_ERROR)
                    ->orWhere('integrity_status', '=', self::INTEGRITY_ERROR)
                    ->orWhere('integrity_status', '=', self::INTEGRITY_CHANGED);
            })
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get system dashboard stats
     */
    public static function getDashboardStats(): array
    {
        // Total systems
        $total = static::query()->whereNull('deleted_at')->count();

        // Active systems
        $active = static::query()->where('status', '=', self::STATUS_ACTIVE)->whereNull('deleted_at')->count();

        // Error systems
        $error = static::query()->where('status', '=', self::STATUS_ERROR)->whereNull('deleted_at')->count();

        // Systems with integrity issues
        $integrityIssues = static::query()
            ->whereIn('integrity_status', [self::INTEGRITY_ERROR, self::INTEGRITY_CHANGED])
            ->whereNull('deleted_at')
            ->count();

        // By type
        $byType = [];
        foreach (self::getSystemTypes() as $type => $label) {
            $byType[$type] = static::query()->where('type', '=', $type)->whereNull('deleted_at')->count();
        }

        // By environment
        $byEnvironment = [];
        foreach (self::getEnvironmentOptions() as $env => $label) {
            $byEnvironment[$env] = static::query()->where('environment', '=', $env)->whereNull('deleted_at')->count();
        }

        return [
            'total' => $total,
            'active' => $active,
            'error' => $error,
            'integrity_issues' => $integrityIssues,
            'by_type' => $byType,
            'by_environment' => $byEnvironment
        ];
    }

    /**
     * Get all system types
     */
    public static function getSystemTypes(): array
    {
        return [
            self::TYPE_APPLICATION => 'Application',
            self::TYPE_SERVICE => 'Service',
            self::TYPE_WEBSITE => 'Website',
            self::TYPE_API => 'API',
            self::TYPE_DATABASE => 'Database',
            self::TYPE_SCRIPT => 'Script'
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
     * Get the server this system belongs to
     */
    public function getServer(): ?Server
    {
        return Server::find($this->server_id);
    }

    /**
     * Update system status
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
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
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
            self::INTEGRITY_CHANGED => 'Changed',
            self::INTEGRITY_ERROR => 'Error',
            self::INTEGRITY_UNKNOWN => 'Unknown'
        ];
    }

    /**
     * Get config files as array
     */
    public function getConfigFilesArray(): array
    {
        if (empty($this->config_files)) {
            return [];
        }

        $files = json_decode($this->config_files, true);
        return is_array($files) ? $files : [];
    }

    /**
     * Set config files
     */
    public function setConfigFiles(array $files): bool
    {
        return $this->update([
            'config_files' => json_encode($files),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get watch directories as array
     */
    public function getWatchDirectoriesArray(): array
    {
        if (empty($this->watch_directories)) {
            return [];
        }

        $dirs = json_decode($this->watch_directories, true);
        return is_array($dirs) ? $dirs : [];
    }

    /**
     * Set watch directories
     */
    public function setWatchDirectories(array $directories): bool
    {
        return $this->update([
            'watch_directories' => json_encode($directories),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get exclude patterns as array
     */
    public function getExcludePatternsArray(): array
    {
        if (empty($this->exclude_patterns)) {
            return [];
        }

        $patterns = json_decode($this->exclude_patterns, true);
        return is_array($patterns) ? $patterns : [];
    }

    /**
     * Set exclude patterns
     */
    public function setExcludePatterns(array $patterns): bool
    {
        return $this->update([
            'exclude_patterns' => json_encode($patterns),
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
     * Check system health (basic URL check)
     */
    public function checkHealth(): bool
    {
        if (!$this->hasHealthCheck()) {
            return false;
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'method' => 'GET'
            ]
        ]);

        $result = @file_get_contents($this->health_check_url, false, $context);
        return $result !== false;
    }

    /**
     * Check if system has health check URL
     */
    public function hasHealthCheck(): bool
    {
        return !empty($this->health_check_url);
    }

    /**
     * Get system full path
     */
    public function getFullPath(): string
    {
        return rtrim($this->directory_path, '/') . '/';
    }
}