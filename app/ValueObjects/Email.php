<?php

declare(strict_types=1);

namespace Hexa\App\ValueObjects;

use Hexa\Core\ValueObject;

/**
 * Email value object — guarantees a valid email format on construction.
 * Two Email objects with the same address are equal.
 */
final class Email extends ValueObject
{
    public readonly string $value;

    public function __construct(string $value)
    {
        $this->value = strtolower(trim($value));
        $this->validate();
    }

    protected function validate(): void
    {
        if (!filter_var($this->value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException(
                "Invalid email address: [{$this->value}]"
            );
        }
    }

    public function __toString(): string { return $this->value; }
}
