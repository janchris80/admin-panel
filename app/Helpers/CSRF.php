<?php

namespace AppOld\Helpers;

use CoreOld\Session;

class CSRF
{
    /**
     * Generate a new CSRF token
     */
    public static function generateToken(): string
    {
        if (!Session::has('csrf_token')) {
            $token = bin2hex(random_bytes(32));
            Session::set('csrf_token', $token);
        } else {
            $token = Session::get('csrf_token');
        }
        
        return $token;
    }

    /**
     * Verify CSRF token
     */
    public static function verifyToken(string $token): bool
    {
        $storedToken = Session::get('csrf_token');
        
        if (!$storedToken || !$token) {
            return false;
        }
        
        return hash_equals($storedToken, $token);
    }

    /**
     * Get CSRF token for forms
     */
    public static function getTokenField(): string
    {
        return '<input type="hidden" name="_token" value="' . self::generateToken() . '">';
    }

    /**
     * Get CSRF token for AJAX requests
     */
    public static function getTokenHeader(): string
    {
        return 'X-CSRF-TOKEN: ' . self::generateToken();
    }

    /**
     * Verify CSRF token from POST data
     */
    public static function verifyPost(): bool
    {
        $token = $_POST['_token'] ?? '';
        return self::verifyToken($token);
    }

    /**
     * Verify CSRF token from headers (for API requests)
     */
    public static function verifyHeader(): bool
    {
        $token = '';
        
        // Try different methods to get headers
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            $token = $headers['X-CSRF-TOKEN'] ?? $headers['x-csrf-token'] ?? '';
        }
        
        // Fallback: check $_SERVER variables
        if (empty($token)) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        }
        
        // Fallback: check for any header with CSRF in the name
        if (empty($token)) {
            foreach ($_SERVER as $key => $value) {
                if (stripos($key, 'HTTP_') === 0 && stripos($key, 'CSRF') !== false) {
                    $token = $value;
                    break;
                }
            }
        }
        
        return self::verifyToken($token);
    }

    /**
     * Require CSRF token or throw exception
     */
    public static function requireToken(): void
    {
        if (!self::verifyPost() && !self::verifyHeader()) {
            throw new \Exception('CSRF token validation failed');
        }
    }
}
