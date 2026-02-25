<?php

declare(strict_types=1);

namespace Hexa\App\Exceptions\Http;

/**
 * Thrown when HTTP request validation fails.
 * Contains field-level error messages.
 */
final class ValidationException extends \RuntimeException
{
    public function __construct(
        private readonly array $errors,
        string $message = 'Validation failed.',
    ) {
        parent::__construct($message, 422);
    }

    /** @return array<string, string[]> */
    public function getErrors(): array { return $this->errors; }
}
