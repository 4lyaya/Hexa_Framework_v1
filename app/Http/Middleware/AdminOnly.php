<?php

declare(strict_types=1);

namespace Hexa\App\Http\Middleware;

use Hexa\Core\Middleware;
use Hexa\Core\Request;
use Hexa\Core\Session;

/**
 * AdminOnly — restricts routes to users with the 'admin' role.
 *
 * Must run after 'auth' middleware so a user session is guaranteed.
 * Aborts with 403 Forbidden if the user exists but is not an admin.
 *
 * Register alias: 'admin' => AdminOnly::class  (app/Http/Kernel.php)
 * Usage in routes: Route::get('/admin', $cb, ['auth', 'admin']);
 *
 * Expected session structure:
 *   $_SESSION['user'] = ['id' => 1, 'name' => '...', 'role' => 'admin']
 */
final class AdminOnly implements Middleware
{
    private const REQUIRED_ROLE = 'admin';

    public function handle(Request $request): void
    {
        $user = (new Session())->get('user');

        if (!is_array($user) || ($user['role'] ?? '') !== self::REQUIRED_ROLE) {
            abort(403);
        }
    }
}
