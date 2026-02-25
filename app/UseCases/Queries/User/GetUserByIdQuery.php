<?php

declare(strict_types=1);

namespace Hexa\App\UseCases\Queries\User;

use Hexa\Core\Query;

/**
 * Requests a single user by their primary key.
 * Handled by: GetUserByIdHandler
 */
final class GetUserByIdQuery extends Query
{
    public function __construct(
        public readonly int $userId,
    ) {}
}
