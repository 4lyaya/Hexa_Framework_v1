<?php

declare(strict_types=1);

namespace Hexa\App\Http\Middleware;

use Hexa\Core\Middleware;
use Hexa\Core\Request;
use Hexa\Core\Session;

/**
 * Authenticate — guards routes that require a logged-in user.
 *
 * Behaviour:
 *   - If the session contains a 'user' key → passes through.
 *   - Otherwise → sets a flash error and redirects to /login.
 *
 * Register alias: 'auth' => Authenticate::class  (app/Http/Kernel.php)
 * Usage in routes: Route::get('/dashboard', $cb, ['auth']);
 */
final class Authenticate implements Middleware
{
    private const REDIRECT_TO    = '/login';
    private const FLASH_KEY      = 'error';
    private const FLASH_MESSAGE  = 'You must be logged in to access that page.';

    public function handle(Request $request): void
    {
        $session = new Session();

        if ($session->get('user') !== null) {
            return;
        }

        $session->setFlash(self::FLASH_KEY, self::FLASH_MESSAGE);
        redirect(self::REDIRECT_TO);
    }
}
