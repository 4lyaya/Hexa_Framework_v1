<?php

declare(strict_types=1);

namespace Hexa\Core;

class Request
{
    // -----------------------------------------------------------------------
    // Path & Method
    // -----------------------------------------------------------------------

    public function getPath(): string
    {
        $uri        = $_SERVER['REQUEST_URI'] ?? '/';
        $path       = explode('?', $uri)[0];
        $scriptDir  = dirname($_SERVER['SCRIPT_NAME']);

        // Strip subfolder prefix (e.g. when running from Laragon subfolder)
        if ($scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir));
        }

        return $path ?: '/';
    }

    public function getMethod(): string
    {
        // Support method spoofing via _method field
        $method = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'] ?? 'GET';
        return strtoupper($method);
    }

    public function isMethod(string $method): bool
    {
        return $this->getMethod() === strtoupper($method);
    }

    public function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    public function wantsJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    // -----------------------------------------------------------------------
    // Input
    // -----------------------------------------------------------------------

    /**
     * Get all sanitized input from GET / POST / JSON body.
     */
    public function all(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($contentType, 'application/json')) {
            $json = file_get_contents('php://input');
            return json_decode($json, true) ?? [];
        }

        $source = match($this->getMethod()) {
            'GET'   => $_GET,
            default => $_POST,
        };

        return array_map(
            fn($v) => htmlspecialchars(strip_tags((string) $v), ENT_QUOTES),
            $source
        );
    }

    /**
     * Get a single input field (sanitized).
     */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * Get only specified keys from input.
     */
    public function only(array $keys): array
    {
        return array_intersect_key($this->all(), array_flip($keys));
    }

    /**
     * Check if input key exists and is not empty.
     */
    public function has(string $key): bool
    {
        $val = $this->all()[$key] ?? null;
        return $val !== null && $val !== '';
    }

    // -----------------------------------------------------------------------
    // Headers & Server
    // -----------------------------------------------------------------------

    public function header(string $key, mixed $default = null): mixed
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $key));
        return $_SERVER[$key] ?? $default;
    }

    public function ip(): string
    {
        return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    // -----------------------------------------------------------------------
    // Files
    // -----------------------------------------------------------------------

    public function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    public function hasFile(string $key): bool
    {
        return isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK;
    }
}
