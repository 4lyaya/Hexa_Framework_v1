<?php

declare(strict_types=1);

namespace Hexa\App\Traits;

use Ramsey\Uuid\Uuid;

/**
 * HasUuid — generates a UUID v4 as the model's primary key.
 * Use for models where integer auto-increment is not desired.
 *
 * Requires the 'id' column to be CHAR(36) or VARCHAR(36) in the migration.
 */
trait HasUuid
{
    public function generateUuid(): string
    {
        return Uuid::uuid4()->toString();
    }

    /** Call in create() before inserting to auto-populate the id. */
    public function withNewUuid(array $data): array
    {
        return array_merge(['id' => $this->generateUuid()], $data);
    }
}
