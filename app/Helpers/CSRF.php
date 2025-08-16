<?php

namespace App\Helpers;

use Core\Session;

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
        }
        
        return Session::get('csrf_token');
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
        $headers = getallheaders();
        $token = $headers['X-CSRF-TOKEN'] ?? '';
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
