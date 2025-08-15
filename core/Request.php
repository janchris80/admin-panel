<?php

namespace Core;

use App\Helpers\CSRF;
use App\Models\User;
use Exception;

class Request
{
    protected array $data = [];
    protected array $files = [];
    protected array $segments = [];
    protected array $query = [];
    protected array $headers = [];
    protected string $method;
    protected string $uri;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->query = $_GET ?? [];
        $this->data = array_merge($_POST, $this->data);

        if (in_array($this->method, ['PUT', 'PATCH', 'DELETE'])) {
            parse_str(file_get_contents('php://input'), $inputData);
            $this->data = array_merge($this->data, $inputData);
        }

        $this->files = $_FILES ?? [];
        $parsedUrl = parse_url($this->uri) ?: [];
        $path = $parsedUrl['path'] ?? '/';
        $trimmedPath = trim($path, '/');
        $this->segments = $trimmedPath === '' ? [] : explode('/', $trimmedPath);
        $this->headers = $this->parseHeaders();
    }

    // Return input data by key or all data
    public function input(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function all(): array
    {
        return $this->data;
    }

    public function only(array $keys): array
    {
        return array_intersect_key($this->data, array_flip($keys));
    }

    public function except(array $keys): array
    {
        $filtered = $this->data;
        foreach ($keys as $key) {
            unset($filtered[$key]);
        }
        return $filtered;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->data);
    }

    public function filled(string $key): bool
    {
        return !empty($this->input($key));
    }

    public function missing(string $key): bool
    {
        return !$this->has($key);
    }

    public function query(string $key, $default = null)
    {
        return $this->query[$key] ?? $default;
    }

    public function queryAll(): array
    {
        return $this->query;
    }

    public function file(string $key)
    {
        if (!$this->hasFile($key)) {
            throw new \RuntimeException("File '$key' not found or not uploaded successfully.");
        }
        return $this->files[$key];
    }

    public function hasFile(string $key): bool
    {
        return isset($this->files[$key]) && $this->files[$key]['error'] === UPLOAD_ERR_OK;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function isMethod(string $method): bool
    {
        return strtoupper($this->method) === strtoupper($method);
    }

    public function fullUrl(): string
    {
        $scheme = $this->isSecure() ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . $host . $this->uri;
    }

    public function url(): string
    {
        $scheme = $this->isSecure() ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $path = parse_url($this->uri, PHP_URL_PATH);
        return $scheme . $host . $path;
    }

    public function path(): string
    {
        return implode('/', $this->segments);
    }

    public function segment(int $index, $default = null)
    {
        return $this->segments[$index - 1] ?? $default;
    }

    public function segments(): array
    {
        return $this->segments;
    }

    public function header(string $name, $default = null)
    {
        $name = strtolower($name);
        return $this->headers[$name] ?? $default;
    }

    public function headersAll(): array
    {
        return $this->headers;
    }

    public function hasHeader(string $name): bool
    {
        $name = strtolower($name);
        return isset($this->headers[$name]);
    }

    public function cookie(string $name, $default = null)
    {
        return $_COOKIE[$name] ?? $default;
    }

    public function hasCookie(string $name): bool
    {
        return isset($_COOKIE[$name]);
    }

    public function sessionGet(string $key, $default = null)
    {
        return Session::get($key, $default);
    }

    public function sessionPut(string $key, $value): void
    {
        Session::set($key, $value);
    }

    public function sessionHas(string $key): bool
    {
        return Session::has($key);
    }

    public function sessionForget(string $key): void
    {
        Session::forget($key);
    }

    public function user(): ?User
    {
        $userData = $this->sessionGet('user');

        if (is_array($userData)) {
            $userModel = new User();
            foreach ($userData as $key => $value) {
                $userModel->{$key} = $value; // Dynamically assign properties
            }
            return $userModel;
        }

        return null; // No authenticated user
    }

    public function isAuthenticated(): bool
    {
        return $this->sessionHas('user');
    }

    public function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    public function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    }

    public function isSecure(): bool
    {
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) {
            return true;
        }
        return false;
    }

    public function isXmlHttpRequest(): bool
    {
        return strtolower($this->header('X-Requested-With') ?? '') === 'xmlhttprequest';
    }

    public function expectsJson(): bool
    {
        $accept = $this->header('Accept');
        return $accept && str_contains($accept, '/json');
    }

    public function isJson(): bool
    {
        $contentType = $this->header('Content-Type');
        return $contentType && str_contains($contentType, 'application/json');
    }

    public function json($key = null, $default = null)
    {
        if (!$this->isJson()) {
            return $default;
        }

        static $jsonData = null;
        if ($jsonData === null) {
            $jsonData = json_decode(file_get_contents('php://input'), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON payload');
            }
        }

        if ($key === null) {
            return $jsonData;
        }

        return $jsonData[$key] ?? $default;
    }

    public function referrer(): string
    {
        return $_SERVER['HTTP_REFERER'] ?? '';
    }

    public function server(string $key, $default = null)
    {
        return $_SERVER[$key] ?? $default;
    }

    public function baseUrl(): string
    {
        $scheme = $this->isSecure() ? 'https://' : 'http://';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . $host;
    }

    public function generateUrl(string $path): string
    {
        return $this->baseUrl() . '/' . ltrim($path, '/');
    }

    private function parseHeaders(): array
    {
        $headers = [];
        if (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            foreach ($requestHeaders as $header => $value) {
                $headers[strtolower($header)] = $value;
            }
        } else {
            foreach ($_SERVER as $key => $value) {
                if (str_starts_with($key, 'HTTP_')) {
                    $header = str_replace('_', '-', strtolower(substr($key, 5)));
                    $headers[$header] = $value;
                } elseif (in_array($key, ['CONTENT_TYPE', 'CONTENT_LENGTH', 'CONTENT_MD5'])) {
                    $header = str_replace('_', '-', strtolower($key));
                    $headers[$header] = $value;
                }
            }
        }
        return $headers;
    }

    public function validate(array $rules): void
    {
        $errors = [];
        $data = $this->all();

        foreach ($rules as $field => $fieldRules) {
            $fieldRules = explode('|', $fieldRules);

            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && empty($data[$field])) {
                    $errors[$field][] = "{$field} is required.";
                } elseif ($rule === 'email' && !filter_var($data[$field] ?? '', FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "{$field} must be a valid email address.";
                } elseif (str_starts_with($rule, 'min:')) {
                    $min = (int)explode(':', $rule)[1];
                    if (strlen($data[$field] ?? '') < $min) {
                        $errors[$field][] = "{$field} must be at least {$min} characters.";
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int)explode(':', $rule)[1];
                    if (strlen($data[$field] ?? '') > $max) {
                        $errors[$field][] = "{$field} must not exceed {$max} characters.";
                    }
                } elseif (str_starts_with($rule, 'regex:')) {
                    $pattern = substr($rule, 6);
                    if (!preg_match($pattern, $data[$field] ?? '')) {
                        $errors[$field][] = "{$field} format is invalid.";
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw new Exception(json_encode($errors, JSON_THROW_ON_ERROR));
        }
    }

    // Validate CSRF token automatically for POST requests
    public static function validateCsrf(): void
    {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['_csrf_token'] ?? null;

            // If CSRF token is invalid, throw a CSRFException
            if (!CSRF::validateCsrfToken($csrfToken)) {
                // Log the CSRF error
                $e = new Exception('CSRF token validation failed.');
                $handler = new ExceptionHandler();
                $handler->logError($e);  // Log the error (you could log it to a specific file for CSRF issues)

                // Show a user-friendly message (this will be caught by the global exception handler)
                throw new CSRFException('CSRF token validation failed. Please refresh the page and try again.');
            }
        }
    }
}