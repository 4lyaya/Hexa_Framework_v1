<?php

declare(strict_types=1);

namespace Hexa\App\DTOs\User;

use Hexa\Core\DTO;

/**
 * Carries validated data for creating a new user.
 * Produced by CreateUserRequest, consumed by CreateUserHandler.
 */
final class CreateUserDTO extends DTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
    ) {}
}
