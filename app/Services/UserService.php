<?php

declare(strict_types=1);

namespace Hexa\App\Services;

use Hexa\App\Contracts\Repository\UserRepositoryInterface;
use Hexa\App\Domain\Entities\UserEntity;
use Hexa\App\DTOs\User\CreateUserDTO;
use Hexa\App\Exceptions\Http\ValidationException;
use Hexa\Core\EventDispatcher;

/**
 * UserService — Application Service that orchestrates user operations.
 *
 * USE WHEN you need to coordinate multiple steps across repositories/actions
 * without going through the CQRS bus. For simple single-entity operations,
 * prefer using Commands/Queries directly.
 *
 * This service sits ABOVE the domain layer (it knows about persistence)
 * but BELOW the HTTP layer (it has no knowledge of requests or responses).
 */
final class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * Register a new user account.
     *
     * @throws ValidationException if the email is already taken
     */
    public function create(CreateUserDTO $dto): UserEntity
    {
        // Business rule: unique email
        if ($this->users->findByEmail($dto->email) !== null) {
            throw new ValidationException(
                ['email' => ['This email address is already registered.']],
                'Email already in use.'
            );
        }

        $user = UserEntity::register($dto->name, $dto->email);
        $this->users->save($user);

        foreach ($user->pullEvents() as $event) {
            EventDispatcher::fire($event);
        }

        return $user;
    }

    /** Activate a user by ID. */
    public function activate(int $userId): UserEntity
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new \DomainException("User [{$userId}] not found.");
        }

        $user->activate();
        $this->users->save($user);

        foreach ($user->pullEvents() as $event) {
            EventDispatcher::fire($event);
        }

        return $user;
    }
}
