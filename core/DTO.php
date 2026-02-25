<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * DTO — Data Transfer Object base class.
 *
 * DTOs are simple value containers for transporting data between layers.
 * They are read-only after construction (readonly properties).
 *
 * Usage:
 *   class CreateUserDTO extends DTO
 *   {
 *       public function __construct(
 *           public readonly string $name,
 *           public readonly string $email,
 *       ) {}
 *   }
 */
abstract class DTO
{
    /** Serialize to plain array for storage/logging. */
    public function toArray(): array
    {
        return get_object_vars($this);
    }

    /** Create from array (useful in tests and factories). */
    public static function fromArray(array $data): static
    {
        return new static(...$data);
    }
}
