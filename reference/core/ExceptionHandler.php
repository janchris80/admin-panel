<?php

namespace Core;

use Exception;

class ExceptionHandler
{
    public function handle($e)
    {
        // Log the error
        $this->logError($e);

        // Show detailed errors in development (useful for debugging)
        if (Env::get('APP_ENV') === 'development') {
            $this->renderDetailedError($e);
        } else {
            // For production, show a generic error message
            $this->renderGenericError();
        }
    }

    public function logError($e)
    {
        $logDir = __DIR__ . '/../logs/';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // Ensure the log directory is writable
        if (!is_writable($logDir)) {
            throw new Exception("Log directory is not writable: {$logDir}");
        }

        // Log file path and log message
        $logFile = $logDir . 'error-' . date('Y-m-d') . '.log';
        $message = "[" . date('Y-m-d H:i:s') . "] " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";

        // Log the error message to the log file
        error_log($message, 3, $logFile);
    }

    protected function renderDetailedError($e)
    {
        echo "<h1>An error occurred</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<p>File: " . $e->getFile() . " on line " . $e->getLine() . "</p>";
    }

    protected function renderGenericError()
    {
        echo "Oops! Something went wrong. Please try again later.";
    }
}
