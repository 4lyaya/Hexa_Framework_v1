<?php

declare(strict_types=1);

namespace Hexa\App\Exceptions\Infrastructure;

/**
 * Thrown when a repository operation fails at the persistence layer.
 * Wraps PDOExceptions or other DB errors with a clean message.
 */
final class RepositoryException extends \RuntimeException
{
    public static function saveFailed(string $entity, \Throwable $previous): self
    {
        return new self("Failed to save [{$entity}]: {$previous->getMessage()}", 500, $previous);
    }

    public static function deleteFailed(string $entity, int|string $id, \Throwable $previous): self
    {
        return new self("Failed to delete [{$entity}] with id [{$id}].", 500, $previous);
    }
}
