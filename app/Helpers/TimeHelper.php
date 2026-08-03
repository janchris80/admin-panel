<?php

namespace AppOld\Helpers;

class TimeHelper
{
    /**
     * Get time ago string (e.g., "2 hours ago", "3 days ago")
     */
    public static function timeAgo(string $datetime): string
    {
        $time = time() - strtotime($datetime);

        if ($time < 1) {
            return 'just now';
        }

        $tokens = [
            31536000 => 'year',
            2592000 => 'month',
            604800 => 'week',
            86400 => 'day',
            3600 => 'hour',
            60 => 'minute',
            1 => 'second'
        ];

        foreach ($tokens as $unit => $text) {
            if ($time < $unit) {
                continue;
            }

            $numberOfUnits = floor($time / $unit);
            $suffix = $numberOfUnits > 1 ? 's' : '';

            return $numberOfUnits . ' ' . $text . $suffix . ' ago';
        }

        return 'just now';
    }

    /**
     * Format duration from seconds to human readable format
     */
    public static function formatDuration(int $seconds): string
    {
        if ($seconds <= 0) {
            return 'Unknown';
        }

        $days = floor($seconds / 86400);
        $hours = floor(($seconds % 86400) / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        if ($days > 0) {
            return "{$days}d {$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            return "{$hours}h {$minutes}m";
        } else {
            return "{$minutes}m";
        }
    }

    /**
     * Check if date is recent (within last 24 hours)
     */
    public static function isRecent(string $datetime): bool
    {
        $time = strtotime($datetime);
        $dayAgo = time() - 86400;

        return $time > $dayAgo;
    }

    /**
     * Get relative date (Today, Yesterday, or date)
     */
    public static function getRelativeDate(string $datetime): string
    {
        $date = date('Y-m-d', strtotime($datetime));
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if ($date === $today) {
            return 'Today at ' . date('g:i A', strtotime($datetime));
        } elseif ($date === $yesterday) {
            return 'Yesterday at ' . date('g:i A', strtotime($datetime));
        } else {
            return date('M j, Y g:i A', strtotime($datetime));
        }
    }
}