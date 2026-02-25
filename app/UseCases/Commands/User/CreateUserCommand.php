<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Commands\User;

use Hexa\Core\Command;

/**
 * Signals the intent to register a new user.
 * Handled by: CreateUserHandler
 *
 * Flow:
 *   Controller → CreateUserCommand → CommandBus → CreateUserHandler
 *             → UserEntity::register() → UserRepository::save()
 *             → EventDispatcher fires UserCreated
 */
final class CreateUserCommand extends Command
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string $password,
    ) {}
}
