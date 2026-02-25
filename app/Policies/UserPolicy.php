<?php

declare(strict_types=1);

namespace Hexa\App\Policies;

/**
 * UserPolicy — authorization rules for User resources.
 *
 * Usage in controller:
 *   $sessionUser = $this->session->get('user');
 *   if (!UserPolicy::canUpdate($sessionUser, $targetUserId)) {
 *       $this->abort(403);
 *   }
 *
 * Methods receive the current user array (from session) and
 * the resource being acted upon.
 */
final class UserPolicy
{
    /**
     * Only admins or the user themselves can update a user record.
     *
     * @param array{id: int, role: string} $actor
     */
    public static function canUpdate(array $actor, int $targetUserId): bool
    {
        return $actor['role'] === 'admin'
            || (int) $actor['id'] === $targetUserId;
    }

    /**
     * Only admins can delete users.
     *
     * @param array{id: int, role: string} $actor
     */
    public static function canDelete(array $actor): bool
    {
        return $actor['role'] === 'admin';
    }

    /**
     * Anyone authenticated can view user profiles.
     *
     * @param array{id: int, role: string} $actor
     */
    public static function canView(array $actor): bool
    {
        return isset($actor['id']);
    }
}
