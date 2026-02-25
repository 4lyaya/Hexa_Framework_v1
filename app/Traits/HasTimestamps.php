<?php

declare(strict_types=1);

namespace Hexa\App\Traits;

/**
 * HasTimestamps — auto-manages created_at and updated_at fields.
 * Attach to Model subclasses that have timestamp columns.
 */
trait HasTimestamps
{
    public function touch(): array
    {
        $now = date('Y-m-d H:i:s');
        return ['updated_at' => $now];
    }

    public function initTimestamps(): array
    {
        $now = date('Y-m-d H:i:s');
        return ['created_at' => $now, 'updated_at' => $now];
    }
}
