<?php

namespace AppOld\Models;

use CoreOld\Model;

class Server extends Model
{
    const TYPE_LOCAL = 'local';
    const TYPE_REMOTE = 'remote';

    // Server type constants
    const TYPE_PRODUCTION = 'production';
    const TYPE_STAGING = 'staging';
    const TYPE_DEVELOPMENT = 'development';
    const STATUS_ONLINE = 'online';
    const STATUS_OFFLINE = 'offline';

    // Status constants
    const STATUS_MAINTENANCE = 'maintenance';
    const STATUS_WARNING = 'warning';
    const ENV_PRODUCTION = 'production';
    const ENV_STAGING = 'staging';

    // Environment constants
    const ENV_DEVELOPMENT = 'development';
    const ENV_TESTING = 'testing';
    protected string $table = 'old_servers';
    protected array $fillable = [
        'name',
        'host',
        'server_type',
        'status',
        'environment',
        'os_type',
        'os_version',
        'cpu_cores',
        'ram_gb',
        'disk_gb',
        'username',
        'password',
        'private_key',
        'port',
        'description',
        'location',
        'tags',
        'last_ping',
        'last_backup',
        'uptime_seconds'
    ];

    /**
     * Get all server types
     */
    public static function getServerTypes(): array
    {
        return [
            self::TYPE_LOCAL => 'Local',
            self::TYPE_REMOTE => 'Remote',
            self::TYPE_PRODUCTION => 'Production',
            self::TYPE_STAGING => 'Staging',
            self::TYPE_DEVELOPMENT => 'Development'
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
     * Get servers by type
     */
    public static function getByType(string $type): array
    {
        return static::query()
            ->where('server_type', '=', $type)
            ->where('deleted_at', 'IS', null)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get servers by status
     */
    public static function getByStatus(string $status): array
    {
        return static::query()
            ->where('status', '=', $status)
            ->where('deleted_at', 'IS', null)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get servers by environment
     */
    public static function getByEnvironment(string $environment): array
    {
        return static::query()
            ->where('environment', '=', $environment)
            ->where('deleted_at', 'IS', null)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get online servers count
     */
    public static function getOnlineCount(): int
    {
        return static::query()
            ->where('status', '=', self::STATUS_ONLINE)
            ->where('deleted_at', 'IS', null)
            ->count();
    }

    /**
     * Get offline servers count
     */
    public static function getOfflineCount(): int
    {
        return static::query()
            ->where('status', '=', self::STATUS_OFFLINE)
            ->where('deleted_at', 'IS', null)
            ->count();
    }

    /**
     * Get servers needing attention (warning or maintenance)
     */
    public static function getNeedingAttention(): array
    {
        return static::query()
            ->whereIn('status', [self::STATUS_WARNING, self::STATUS_MAINTENANCE])
            ->where('deleted_at', 'IS', null)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get server statistics for dashboard
     */
    public static function getDashboardStats(): array
    {
        // Total servers
        $total = static::query()->where('deleted_at', 'IS', null)->count();

        // Online servers
        $online = static::query()->where('status', '=', self::STATUS_ONLINE)->where('deleted_at', 'IS', null)->count();

        // Offline servers
        $offline = static::query()->where('status', '=', self::STATUS_OFFLINE)->where('deleted_at', 'IS', null)->count(
        );

        // Warning servers
        $warning = static::query()->where('status', '=', self::STATUS_WARNING)->where('deleted_at', 'IS', null)->count(
        );

        // Maintenance servers
        $maintenance = static::query()->where('status', '=', self::STATUS_MAINTENANCE)->where(
            'deleted_at',
            'IS',
            null
        )->count();

        // By type - we'll need to implement this differently since QueryBuilder doesn't support GROUP BY yet
        $byType = [
            self::TYPE_LOCAL => static::query()->where('server_type', '=', self::TYPE_LOCAL)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::TYPE_REMOTE => static::query()->where('server_type', '=', self::TYPE_REMOTE)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::TYPE_PRODUCTION => static::query()->where('server_type', '=', self::TYPE_PRODUCTION)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::TYPE_STAGING => static::query()->where('server_type', '=', self::TYPE_STAGING)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::TYPE_DEVELOPMENT => static::query()->where('server_type', '=', self::TYPE_DEVELOPMENT)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
        ];

        // By environment
        $byEnvironment = [
            self::ENV_PRODUCTION => static::query()->where('environment', '=', self::ENV_PRODUCTION)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::ENV_STAGING => static::query()->where('environment', '=', self::ENV_STAGING)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::ENV_DEVELOPMENT => static::query()->where('environment', '=', self::ENV_DEVELOPMENT)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
            self::ENV_TESTING => static::query()->where('environment', '=', self::ENV_TESTING)->where(
                'deleted_at',
                'IS',
                null
            )->count(),
        ];

        return [
            'total' => $total,
            'online' => $online,
            'offline' => $offline,
            'warning' => $warning,
            'maintenance' => $maintenance,
            'by_type' => $byType,
            'by_environment' => $byEnvironment
        ];
    }

    /**
     * Update server status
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
            self::STATUS_WARNING => 'Warning'
        ];
    }

    /**
     * Update server uptime
     */
    public function updateUptime(int $uptimeSeconds): bool
    {
        return $this->update([
            'uptime_seconds' => $uptimeSeconds,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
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
     * Add tag to server
     */
    public function addTag(string $tag): bool
    {
        $tags = $this->getTagsArray();
        if (!in_array($tag, $tags)) {
            $tags[] = $tag;
            return $this->setTags($tags);
        }
        return true;
    }

    /**
     * Get server tags as array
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
     * Set server tags
     */
    public function setTags(array $tags): bool
    {
        return $this->update([
            'tags' => json_encode($tags),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Remove tag from server
     */
    public function removeTag(string $tag): bool
    {
        $tags = $this->getTagsArray();
        $tags = array_filter($tags, fn($t) => $t !== $tag);
        return $this->setTags(array_values($tags));
    }

    /**
     * Get formatted uptime
     */
    public function getFormattedUptime(): string
    {
        if ($this->uptime_seconds <= 0) {
            return 'Unknown';
        }

        $days = floor($this->uptime_seconds / 86400);
        $hours = floor(($this->uptime_seconds % 86400) / 3600);
        $minutes = floor(($this->uptime_seconds % 3600) / 60);

        if ($days > 0) {
            return "{$days}d {$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h {$minutes}m";
        } else {
            return "{$minutes}m";
        }
    }

    /**
     * Get server specifications summary
     */
    public function getSpecsSummary(): string
    {
        $specs = [];

        if ($this->os_type) {
            $specs[] = $this->os_type;
        }
        if ($this->os_version) {
            $specs[] = $this->os_version;
        }
        if ($this->cpu_cores) {
            $specs[] = "{$this->cpu_cores} CPU";
        }
        if ($this->ram_gb) {
            $specs[] = "{$this->ram_gb}GB RAM";
        }
        if ($this->disk_gb) {
            $specs[] = "{$this->disk_gb}GB Disk";
        }

        return implode(', ', $specs);
    }

    /**
     * Check if server is accessible (basic ping test)
     */
    public function isAccessible(): bool
    {
        // Simple ping test (you can enhance this with SSH connection test)
        $output = [];
        $returnVar = 0;

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows
            exec("ping -n 1 " . escapeshellarg($this->host), $output, $returnVar);
        } else {
            // Linux/Mac
            exec("ping -c 1 " . escapeshellarg($this->host), $output, $returnVar);
        }

        return $returnVar === 0;
    }
}
