<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Handlers\User;

use Hexa\App\Contracts\Repository\UserRepositoryInterface;
use Hexa\App\Domain\Entities\UserEntity;
use Hexa\App\UseCases\Commands\User\CreateUserCommand;
use Hexa\Core\EventDispatcher;

/**
 * Handles CreateUserCommand.
 *
 * Responsibilities:
 *  1. Create the UserEntity (which records UserCreated event internally)
 *  2. Persist via the repository
 *  3. Dispatch domain events
 *
 * This handler has NO knowledge of HTTP, sessions, or views.
 */
final class CreateUserHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function handle(CreateUserCommand $command): UserEntity
    {
        $user = UserEntity::register($command->name, $command->email);

        $this->users->save($user);

        // Pull and fire any events recorded during entity construction
        foreach ($user->pullEvents() as $event) {
            EventDispatcher::fire($event);
        }

        return $user;
    }
}
