<?php

namespace CoreOld;

class ErrorHandler
{
    private static bool $initialized = false;
    private static string $logFile;
    private static bool $debugMode;

    public static function init(): void
    {
        if (self::$initialized) {
            return;
        }

        self::$logFile = __DIR__ . '/../logs/error.log';
        self::$debugMode = Env::get('APP_DEBUG', false);

        // Set error handlers
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
        register_shutdown_function([self::class, 'handleShutdown']);

        // Create logs directory if it doesn't exist
        $logDir = dirname(self::$logFile);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        self::$initialized = true;
    }

    /**
     * Handle PHP errors
     */
    public static function handleError(int $level, string $message, string $file = '', int $line = 0): bool
    {
        if (error_reporting() === 0) {
            return false; // Suppress error if error reporting is disabled
        }

        $error = [
            'type' => 'PHP Error',
            'level' => self::getErrorLevel($level),
            'message' => $message,
            'file' => $file,
            'line' => $line,
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
        ];

        self::logError($error);

        if (self::$debugMode) {
            self::displayError($error);
        } else {
            self::displayGenericError();
        }

        return true;
    }

    /**
     * Handle uncaught exceptions
     */
    public static function handleException(\Throwable $exception): void
    {
        $error = [
            'type' => 'Exception',
            'class' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'timestamp' => date('Y-m-d H:i:s'),
            'url' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
            'method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown',
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
        ];

        self::logError($error);

        if (self::$debugMode) {
            self::displayException($error);
        } else {
            self::displayGenericError();
        }
    }

    /**
     * Handle fatal errors
     */
    public static function handleShutdown(): void
    {
        $error = error_get_last();
        
        if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            $errorData = [
                'type' => 'Fatal Error',
                'level' => self::getErrorLevel($error['type']),
                'message' => $error['message'],
                'file' => $error['file'],
                'line' => $error['line'],
                'timestamp' => date('Y-m-d H:i:s'),
                'url' => $_SERVER['REQUEST_URI'] ?? 'Unknown',
                'method' => $_SERVER['REQUEST_METHOD'] ?? 'Unknown',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
            ];

            self::logError($errorData);

            if (self::$debugMode) {
                self::displayError($errorData);
            } else {
                self::displayGenericError();
            }
        }
    }

    /**
     * Log error to file
     */
    private static function logError(array $error): void
    {
        $logEntry = sprintf(
            "[%s] %s: %s in %s on line %d\n",
            $error['timestamp'],
            $error['type'],
            $error['message'],
            $error['file'],
            $error['line']
        );

        if (isset($error['trace'])) {
            $logEntry .= "Stack trace:\n" . $error['trace'] . "\n";
        }

        $logEntry .= "URL: {$error['url']} | Method: {$error['method']} | IP: {$error['ip']}\n";
        $logEntry .= str_repeat('-', 80) . "\n";

        file_put_contents(self::$logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Display error in debug mode
     */
    private static function displayError(array $error): void
    {
        if (headers_sent()) {
            echo "\n\n";
        } else {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }

        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Error - Admin Panel</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
                .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .error-header { color: #dc3545; border-bottom: 2px solid #dc3545; padding-bottom: 10px; margin-bottom: 20px; }
                .error-details { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .error-file { font-family: monospace; background: #e9ecef; padding: 5px; border-radius: 3px; }
                .error-trace { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-header">
                    <h1>🚨 ' . htmlspecialchars($error['type']) . '</h1>
                </div>
                
                <div class="error-details">
                    <p><strong>Message:</strong> ' . htmlspecialchars($error['message']) . '</p>
                    <p><strong>File:</strong> <span class="error-file">' . htmlspecialchars($error['file']) . '</span></p>
                    <p><strong>Line:</strong> ' . $error['line'] . '</p>
                    <p><strong>Time:</strong> ' . htmlspecialchars($error['timestamp']) . '</p>
                </div>';

        if (isset($error['trace'])) {
            echo '<div class="error-trace">' . htmlspecialchars($error['trace']) . '</div>';
        }

        echo '</div></body></html>';
    }

    /**
     * Display exception in debug mode
     */
    private static function displayException(array $error): void
    {
        if (headers_sent()) {
            echo "\n\n";
        } else {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }

        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Exception - Admin Panel</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
                .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .error-header { color: #dc3545; border-bottom: 2px solid #dc3545; padding-bottom: 10px; margin-bottom: 20px; }
                .error-details { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .error-file { font-family: monospace; background: #e9ecef; padding: 5px; border-radius: 3px; }
                .error-trace { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-header">
                    <h1>💥 ' . htmlspecialchars($error['class']) . '</h1>
                </div>
                
                <div class="error-details">
                    <p><strong>Message:</strong> ' . htmlspecialchars($error['message']) . '</p>
                    <p><strong>File:</strong> <span class="error-file">' . htmlspecialchars($error['file']) . '</span></p>
                    <p><strong>Line:</strong> ' . $error['line'] . '</p>
                    <p><strong>Time:</strong> ' . htmlspecialchars($error['timestamp']) . '</p>
                </div>';

        if (isset($error['trace'])) {
            echo '<div class="error-trace">' . htmlspecialchars($error['trace']) . '</div>';
        }

        echo '</div></body></html>';
    }

    /**
     * Display generic error for production
     */
    private static function displayGenericError(): void
    {
        if (headers_sent()) {
            echo "\n\n";
        } else {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }

        echo '<!DOCTYPE html>
        <html>
        <head>
            <title>Error - Admin Panel</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; text-align: center; }
                .error-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
                .error-icon { font-size: 48px; margin-bottom: 20px; }
                .error-message { color: #6c757d; margin-bottom: 20px; }
                .error-actions { margin-top: 30px; }
                .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 0 10px; }
                .btn:hover { background: #0056b3; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-icon">⚠️</div>
                <h1>Something went wrong</h1>
                <p class="error-message">We encountered an error while processing your request. Our team has been notified and is working to fix it.</p>
                <div class="error-actions">
                    <a href="/" class="btn">Go Home</a>
                    <a href="javascript:history.back()" class="btn">Go Back</a>
                </div>
            </div>
        </body>
        </html>';
    }

    /**
     * Get human-readable error level
     */
    private static function getErrorLevel(int $level): string
    {
        $levels = [
            E_ERROR => 'E_ERROR',
            E_WARNING => 'E_WARNING',
            E_PARSE => 'E_PARSE',
            E_NOTICE => 'E_NOTICE',
            E_CORE_ERROR => 'E_CORE_ERROR',
            E_CORE_WARNING => 'E_CORE_WARNING',
            E_COMPILE_ERROR => 'E_COMPILE_ERROR',
            E_COMPILE_WARNING => 'E_COMPILE_WARNING',
            E_USER_ERROR => 'E_USER_ERROR',
            E_USER_WARNING => 'E_USER_WARNING',
            E_USER_NOTICE => 'E_USER_NOTICE',
            E_STRICT => 'E_STRICT',
            E_RECOVERABLE_ERROR => 'E_RECOVERABLE_ERROR',
            E_DEPRECATED => 'E_DEPRECATED',
            E_USER_DEPRECATED => 'E_USER_DEPRECATED'
        ];

        return $levels[$level] ?? 'UNKNOWN';
    }
}
