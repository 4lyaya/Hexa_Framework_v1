<?php

declare(strict_types=1);

namespace Hexa\App\Http\Middleware;

use Hexa\Core\Middleware;
use Hexa\Core\Request;
use Hexa\Core\Session;

/**
 * RedirectIfAuthenticated — guards guest-only routes (login, register).
 *
 * Behaviour:
 *   - If the session contains a 'user' key → redirects away.
 *   - Otherwise → passes through.
 *
 * Register alias: 'guest' => RedirectIfAuthenticated::class  (app/Http/Kernel.php)
 * Usage in routes: Route::get('/login', $cb, ['guest']);
 */
final class RedirectIfAuthenticated implements Middleware
{
    /** Where to send already-authenticated users. */
    private const REDIRECT_TO = '/dashboard';

    public function handle(Request $request): void
    {
        $session = new Session();

        if ($session->get('user') !== null) {
            redirect(self::REDIRECT_TO);
        }
    }
}
