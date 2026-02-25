<?php

declare(strict_types=1);

namespace Hexa\App\Exceptions\Domain;

/**
 * Thrown when a requested User entity does not exist.
 * The HTTP layer maps this to a 404 response.
 */
final class UserNotFoundException extends \DomainException
{
    public function __construct(int|string $id)
    {
        parent::__construct("User [{$id}] not found.", 404);
    }
}
