<?php

declare(strict_types=1);

namespace Hexa\App\Observers;

use Hexa\Core\Model;

/**
 * UserObserver — reacts to User model lifecycle events.
 *
 * Register in bootstrap/observers.php:
 *   UserObserver::observe(User::class);
 *
 * Supported hooks: creating, created, updating, updated, deleting, deleted
 *
 * NOTE: This is for infrastructure-level reactions (logging, cache clearing).
 * Domain business logic belongs in Domain Events + Listeners.
 */
final class UserObserver
{
    public function created(mixed $user): void
    {
        error_log("[Observer] User created: id={$user->id} email={$user->email}");
    }

    public function updated(mixed $user): void
    {
        error_log("[Observer] User updated: id={$user->id}");
    }

    public function deleted(mixed $user): void
    {
        error_log("[Observer] User deleted: id={$user->id}");
    }

    /** Attach this observer to a model class (static factory). */
    public static function observe(string $modelClass): void
    {
        // In a full framework this would hook into model lifecycle events.
        // Hexa implementation: register via EventDispatcher.
    }
}
