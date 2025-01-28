<?php

namespace App\Helpers;

use Core\Controller;
use Symfony\Component\VarDumper\VarDumper;

class Helper
{
    public static string $defaultHome = '/server';

    public static function sanitizeInput($input): string
    {
        return htmlspecialchars(strip_tags(trim($input)));
    }

    public static function generateCsrfToken()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCsrfToken($token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function logAction($userId, $action): void
    {
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action) VALUES (?, ?)");
        $stmt->execute([$userId, $action]);
    }

    public static function abort(int $statusCode, string $message = '')
    {
        http_response_code($statusCode);
        echo $message ?: self::getDefaultErrorMessage($statusCode);
        exit;
    }

    public static function dd(...$data)
    {
        foreach ($data as $item) {
            VarDumper::dump($item);
        }
        exit;
    }

    public static function dump(...$data)
    {
        foreach ($data as $item) {
            VarDumper::dump($item);
        }
    }

    private static function getDefaultErrorMessage(int $statusCode): string
    {
        $messages = [
            403 => 'Forbidden: You do not have permission to access this page.',
            404 => 'Not Found: The requested resource could not be found.',
            500 => 'Internal Server Error: Something went wrong on our end.',
        ];
        return $messages[$statusCode] ?? 'An error occurred.';
    }

    public static function redirect(string $url, int $statusCode = 302, string $message = null): void
    {
        $controller = new Controller();
        $controller->redirect($url, $statusCode, $message);
    }

    public static function view(string $view, array $data = [], string $layout = 'layouts/base'): string
    {
        $controller = new Controller();
        return $controller->view($view, $data, $layout);
    }
}