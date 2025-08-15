<?php

namespace Core;

class Response
{
    /**
     * Return a JSON response.
     *
     * @param array $data
     * @param int $statusCode
     * @param array $headers
     * @return false|string
     */
    public function json(array $data, int $statusCode = 200, array $headers = []): bool|string
    {
        // Set HTTP status code
        http_response_code($statusCode);

        // Set headers
        header('Content-Type: application/json');
        foreach ($headers as $key => $value) {
            header("$key: $value");
        }

        // Output JSON-encoded data
        return json_encode($data);
    }
}
