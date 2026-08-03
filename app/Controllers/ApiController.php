<?php

namespace AppOld\Controllers;

use AppOld\Helpers\CSRF;
use AppOld\Helpers\PermissionHelper;
use AppOld\Helpers\Security;
use CoreOld\Controller;
use CoreOld\Session;

abstract class ApiController extends Controller
{
    protected array $response = [
        'success' => false,
        'message' => '',
        'data' => null,
        'errors' => []
    ];

    public function __construct()
    {
        // Set JSON content type for all API responses
        header('Content-Type: application/json');

        // Check if user is authenticated
        if (!Session::has('user')) {
            $this->unauthorized('Authentication required');
        }

        // Verify CSRF token for non-GET requests
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            try {
                CSRF::requireToken();
            } catch (\Exception $e) {
                $this->forbidden('CSRF token validation failed');
            }
        }
    }

    /**
     * Send success response
     */
    protected function success($data = null, string $message = 'Success'): void
    {
        $this->response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
            'errors' => []
        ];

        $this->sendResponse();
    }

    /**
     * Send error response
     */
    protected function error(string $message, array $errors = [], $data = null): void
    {
        $this->response = [
            'success' => false,
            'message' => $message,
            'data' => $data,
            'errors' => $errors
        ];

        $this->sendResponse();
    }

    /**
     * Send validation error response
     */
    protected function validationError(array $errors, string $message = 'Validation failed'): void
    {
        $this->error($message, $errors);
    }

    /**
     * Send unauthorized response
     */
    protected function unauthorized(string $message = 'Unauthorized'): void
    {
        http_response_code(401);
        $this->error($message);
    }

    /**
     * Send forbidden response
     */
    protected function forbidden(string $message = 'Forbidden'): void
    {
        http_response_code(403);
        $this->error($message);
    }

    /**
     * Send not found response
     */
    protected function notFound(string $message = 'Resource not found'): void
    {
        http_response_code(404);
        $this->error($message);
    }

    /**
     * Send server error response
     */
    protected function serverError(string $message = 'Internal server error'): void
    {
        http_response_code(500);
        $this->error($message);
    }

    /**
     * Check permission and return error if not allowed
     */
    protected function requirePermission(string $permission): bool
    {
        if (!PermissionHelper::hasPermission($permission)) {
            $this->forbidden('Insufficient permissions');
            return false;
        }
        return true;
    }

    /**
     * Check any permission and return error if not allowed
     */
    protected function requireAnyPermission(array $permissions): bool
    {
        if (!PermissionHelper::hasAnyPermission($permissions)) {
            $this->forbidden('Insufficient permissions');
            return false;
        }
        return true;
    }

    /**
     * Get cleaned input data
     */
    protected function getInput(): array
    {
        $input = [];

        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $input = $_GET;
                break;
            case 'POST':
                $input = $_POST;
                break;
            case 'PUT':
            case 'PATCH':
            case 'DELETE':
                parse_str(file_get_contents('php://input'), $input);
                break;
        }

        // Remove CSRF token from input
        unset($input['_token']);

        return Security::cleanInputArray($input);
    }

    /**
     * Get JSON input data
     */
    protected function getJsonInput(): array
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('Invalid JSON data');
        }

        return Security::cleanInputArray($data ?? []);
    }

    /**
     * Get single input value
     */
    protected function getInputValue(string $key, $default = null)
    {
        $input = $this->getInput();
        return $input[$key] ?? $default;
    }

    /**
     * Validate required fields
     */
    protected function validateRequired(array $fields): bool
    {
        $input = $this->getInput();
        $missing = [];

        foreach ($fields as $field) {
            if (!isset($input[$field]) || (is_string($input[$field]) && trim($input[$field]) === '')) {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            $this->validationError([
                'required' => 'The following fields are required: ' . implode(', ', $missing)
            ]);
            return false;
        }

        return true;
    }

    /**
     * Send the JSON response
     */
    private function sendResponse(): void
    {
        echo json_encode($this->response, JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Handle OPTIONS request for CORS
     */
    public function options(): void
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-TOKEN, Authorization');
        header('Access-Control-Max-Age: 86400');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}
