<?php

declare(strict_types=1);

namespace Hexa\App\Contracts\Repository;

/**
 * Base contract for all repository implementations.
 * Concrete implementations live in app/Repositories/.
 */
interface RepositoryInterface
{
    public function findById(int|string $id): mixed;
    public function all(): array;
    public function save(object $entity): void;
    public function delete(int|string $id): void;
}
