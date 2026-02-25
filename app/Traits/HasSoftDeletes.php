<?php

declare(strict_types=1);

namespace Hexa\App\Traits;

/**
 * HasSoftDeletes — adds soft delete support to Model subclasses.
 *
 * Instead of DELETE FROM table WHERE id = ?, sets deleted_at timestamp.
 * Requires a nullable deleted_at DATETIME column in the migration.
 *
 * Usage in Model subclass:
 *   use HasSoftDeletes;
 *   $this->softDelete($id);      // marks as deleted
 *   $this->restore($id);         // nulls deleted_at
 *   $this->onlyTrashed()->get(); // query deleted records
 */
trait HasSoftDeletes
{
    public function softDelete(int $id): bool
    {
        $stmt = static::$pdo->prepare(
            "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    public function restore(int $id): bool
    {
        $stmt = static::$pdo->prepare(
            "UPDATE {$this->table} SET deleted_at = NULL WHERE id = :id"
        );
        return $stmt->execute(['id' => $id]);
    }

    public function withTrashed(): static
    {
        return $this; // no filter = includes soft-deleted
    }

    public function onlyTrashed(): static
    {
        return $this->where('deleted_at', 'IS NOT', 'NULL');
    }

    /** Append to every query to exclude soft-deleted records. */
    protected function withoutTrashedClause(): string
    {
        return 'AND deleted_at IS NULL';
    }
}
