<?php

declare(strict_types=1);

namespace Hexa\App\Contracts\Repository;

use Hexa\App\Domain\Entities\UserEntity;

/**
 * Contract for all User persistence implementations.
 * Bound to EloquentUserRepository in bootstrap/bindings.php.
 *
 * Usage in services/actions:
 *   public function __construct(private UserRepositoryInterface $users) {}
 */
interface UserRepositoryInterface extends RepositoryInterface
{
    public function findByEmail(string $email): ?UserEntity;

    /** @return UserEntity[] */
    public function findActive(): array;
}
