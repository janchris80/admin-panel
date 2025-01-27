<?php

namespace Core;

use Exception;

class ExceptionHandler
{
    public function handle(Exception $e)
    {
        $this->logError($e);

        // Show detailed errors in development
        if (Env::get('APP_ENV') === 'development') {
            $this->renderDetailedError($e);
        } else {
            $this->renderGenericError();
        }
    }

    protected function logError(Exception $e)
    {
        $logDir = __DIR__ . '/../logs/';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        $logFile = $logDir . 'error-' . date('Y-m-d') . '.log';
        $message = "[" . date('Y-m-d H:i:s') . "] " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine() . "\n";

        error_log($message, 3, $logFile);
    }

    protected function renderDetailedError(Exception $e)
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
