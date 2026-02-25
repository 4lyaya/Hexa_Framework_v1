<?php

declare(strict_types=1);

namespace Hexa\Core;

class Validator
{
    protected array $errors = [];

    /**
     * Validate input data against a set of rules.
     *
     * Supported rules (pipe-separated):
     *   required, email, min:N, max:N, numeric, alpha, confirmed
     *
     * Example:
     *   $rules = ['email' => 'required|email', 'password' => 'required|min:8|confirmed'];
     */
    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach (explode('|', $fieldRules) as $rule) {
                $this->applyRule($field, $value, $rule, $data);
            }
        }

        return empty($this->errors);
    }

    protected function applyRule(string $field, mixed $value, string $rule, array $data): void
    {
        $label = ucfirst(str_replace('_', ' ', $field));

        match (true) {
            $rule === 'required' => (function () use ($field, $value, $label) {
                if ($value === null || $value === '') {
                    $this->addError($field, "{$label} is required.");
                }
            })(),

            $rule === 'email' => (function () use ($field, $value, $label) {
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "{$label} must be a valid email address.");
                }
            })(),

            $rule === 'numeric' => (function () use ($field, $value, $label) {
                if (!empty($value) && !is_numeric($value)) {
                    $this->addError($field, "{$label} must be a number.");
                }
            })(),

            $rule === 'alpha' => (function () use ($field, $value, $label) {
                if (!empty($value) && !ctype_alpha($value)) {
                    $this->addError($field, "{$label} may only contain letters.");
                }
            })(),

            $rule === 'confirmed' => (function () use ($field, $value, $data, $label) {
                if ($value !== ($data["{$field}_confirmation"] ?? null)) {
                    $this->addError($field, "{$label} confirmation does not match.");
                }
            })(),

            str_starts_with($rule, 'min:') => (function () use ($field, $value, $rule, $label) {
                $min = (int) substr($rule, 4);
                if (!empty($value) && strlen((string) $value) < $min) {
                    $this->addError($field, "{$label} must be at least {$min} characters.");
                }
            })(),

            str_starts_with($rule, 'max:') => (function () use ($field, $value, $rule, $label) {
                $max = (int) substr($rule, 4);
                if (!empty($value) && strlen((string) $value) > $max) {
                    $this->addError($field, "{$label} may not exceed {$max} characters.");
                }
            })(),

            default => null,
        };
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }
}
