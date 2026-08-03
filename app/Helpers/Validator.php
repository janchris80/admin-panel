<?php

namespace AppOld\Helpers;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Validate required fields
     */
    public function required(array $fields): self
    {
        foreach ($fields as $field) {
            $value = $this->data[$field] ?? '';
            if (empty($value) && $value !== '0') {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            }
        }
        return $this;
    }

    /**
     * Validate email format
     */
    public function email(string $field): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' must be a valid email address';
        }
        return $this;
    }

    /**
     * Validate minimum length
     */
    public function minLength(string $field, int $min): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && strlen($value) < $min) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " must be at least {$min} characters long";
        }
        return $this;
    }

    /**
     * Validate maximum length
     */
    public function maxLength(string $field, int $max): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && strlen($value) > $max) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " must not exceed {$max} characters";
        }
        return $this;
    }

    /**
     * Validate numeric value
     */
    public function numeric(string $field): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !is_numeric($value)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' must be a number';
        }
        return $this;
    }

    /**
     * Validate integer value
     */
    public function integer(string $field): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' must be an integer';
        }
        return $this;
    }

    /**
     * Validate URL format
     */
    public function url(string $field): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
            $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' must be a valid URL';
        }
        return $this;
    }

    /**
     * Validate date format
     */
    public function date(string $field, string $format = 'Y-m-d'): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value)) {
            $date = \DateTime::createFromFormat($format, $value);
            if (!$date || $date->format($format) !== $value) {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " must be a valid date in {$format} format";
            }
        }
        return $this;
    }

    /**
     * Validate unique value in database
     */
    public function unique(string $field, string $table, string $column = null, int $excludeId = null): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value)) {
            $column = $column ?: $field;
            
            $db = \CoreOld\Database::getConnection();
            $sql = "SELECT COUNT(*) FROM {$table} WHERE {$column} = ?";
            $params = [$value];
            
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                $this->errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' already exists';
            }
        }
        return $this;
    }

    /**
     * Validate custom rule with callback
     */
    public function custom(string $field, callable $callback, string $message): self
    {
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !$callback($value)) {
            $this->errors[$field][] = $message;
        }
        return $this;
    }

    /**
     * Check if validation passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Check if validation failed
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Get all validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get errors for specific field
     */
    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }

    /**
     * Get first error for specific field
     */
    public function getFirstError(string $field): ?string
    {
        $errors = $this->getFieldErrors($field);
        return $errors[0] ?? null;
    }

    /**
     * Get all error messages as flat array
     */
    public function getAllErrorMessages(): array
    {
        $messages = [];
        foreach ($this->errors as $fieldErrors) {
            $messages = array_merge($messages, $fieldErrors);
        }
        return $messages;
    }
}
