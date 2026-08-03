<?php
// /app/Helpers/CSRF.php
namespace App\Helpers;

use Core\Session;

class CSRF
{
    // Function to generate CSRF token

    public static function generateCsrfToken()
    {
        Session::start();

        if (empty(Session::get('csrf_token'))) {
            Session::set('csrf_token', md5(uniqid(rand(), true)));
        }
        return Session::get('csrf_token');
    }

    public static function validateCsrfToken($token): bool
    {
        return $token && Session::has('csrf_token') && hash_equals(Session::get('csrf_token'), $token);
    }

    // Function to automatically inject CSRF token into forms
    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars(self::generateCsrfToken()) . '">';
    }

    // Add CSRF token as a meta tag in the <head> section
    public static function csrfMetaTag(): string
    {
        return '<meta name="csrf-token" content="' . htmlspecialchars(self::generateCsrfToken()) . '">';
    }
}
