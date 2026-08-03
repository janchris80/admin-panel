<?php

namespace Core;

class ErrorHandler
{
    /**
     * Format errors dynamically for validation or general exceptions.
     * @param mixed $error
     * @return array
     */
    public static function format($error): array
    {
        // If the error is JSON-encoded (validation errors), decode it
        $decodedErrors = json_decode($error, true);

        if (is_array($decodedErrors)) {
            return $decodedErrors; // Validation errors already in array format
        }

        // Otherwise, return a general error as an array
        return ['general' => [$error]];
    }
}
