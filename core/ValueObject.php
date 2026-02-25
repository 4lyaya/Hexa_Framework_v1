<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * ValueObject — base class for immutable domain value objects.
 *
 * Value objects are defined by their value, not identity.
 * Two Money(100, 'USD') objects are equal regardless of reference.
 *
 * Extend this and use readonly properties for immutability.
 *
 * Usage:
 *   class Email extends ValueObject
 *   {
 *       public function __construct(public readonly string $value)
 *       {
 *           $this->validate();
 *       }
 *
 *       protected function validate(): void
 *       {
 *           if (!filter_var($this->value, FILTER_VALIDATE_EMAIL)) {
 *               throw new \InvalidArgumentException("Invalid email: {$this->value}");
 *           }
 *       }
 *   }
 */
abstract class ValueObject
{
    /** Structural equality — same class and same property values. */
    public function equals(self $other): bool
    {
        return static::class === $other::class
            && $this->toArray() === $other->toArray();
    }

    protected function toArray(): array
    {
        return get_object_vars($this);
    }

    /** Optional: override in subclass to enforce invariants. */
    protected function validate(): void {}
}
