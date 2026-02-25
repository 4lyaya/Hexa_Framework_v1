<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Handlers\User;

use Hexa\App\Contracts\Repository\UserRepositoryInterface;
use Hexa\App\Domain\Entities\UserEntity;
use Hexa\App\UseCases\Queries\User\GetUserByIdQuery;
use Hexa\App\Exceptions\Domain\UserNotFoundException;

/** Handles GetUserByIdQuery — pure read, no side effects. */
final class GetUserByIdHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function handle(GetUserByIdQuery $query): UserEntity
    {
        $user = $this->users->findById($query->userId);

        if ($user === null) {
            throw new UserNotFoundException($query->userId);
        }

        return $user;
    }
}
