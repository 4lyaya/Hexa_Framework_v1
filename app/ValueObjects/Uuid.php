<?php

declare(strict_types=1);

namespace Hexa\App\ValueObjects;

use Hexa\Core\ValueObject;
use Ramsey\Uuid\Uuid as RamseyUuid;

/**
 * Uuid value object — wraps ramsey/uuid for type-safe identifiers.
 *
 * Usage:
 *   $id = Uuid::generate();
 *   $id = Uuid::from('550e8400-e29b-41d4-a716-446655440000');
 */
final class Uuid extends ValueObject
{
    public readonly string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
        $this->validate();
    }

    public static function generate(): self
    {
        return new self(RamseyUuid::uuid4()->toString());
    }

    public static function from(string $value): self
    {
        return new self($value);
    }

    protected function validate(): void
    {
        if (!RamseyUuid::isValid($this->value)) {
            throw new \InvalidArgumentException("Invalid UUID: [{$this->value}]");
        }
    }

    public function __toString(): string { return $this->value; }
}
