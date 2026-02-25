<?php

declare(strict_types=1);

namespace Hexa\App\Exceptions\Domain;

/**
 * Thrown when a domain business rule is violated.
 * Maps to HTTP 422 Unprocessable Entity.
 *
 * Usage:
 *   throw new BusinessRuleException("User must be active to place an order.");
 */
final class BusinessRuleException extends \DomainException
{
    public function __construct(string $message, private readonly string $rule = '')
    {
        parent::__construct($message, 422);
    }

    public function getRule(): string { return $this->rule; }
}
