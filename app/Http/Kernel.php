<?php

declare(strict_types=1);

namespace Hexa\App\Http;

use Hexa\App\Http\Middleware\Authenticate;
use Hexa\App\Http\Middleware\RedirectIfAuthenticated;

/**
 * HTTP Kernel — central middleware registry.
 *
 * Two categories of middleware:
 *
 *   Global   — Executed on every single request, unconditionally.
 *   Named    — Assigned per-route via an alias string.
 *
 * Adding a new named middleware:
 *   1. Create the class in app/Http/Middleware/
 *   2. Register an alias below
 *   3. Use the alias in routes/web.php
 *
 * @see \Hexa\Core\Router::resolve()
 */
final class Kernel
{
    /**
     * Middleware that runs on every incoming request.
     *
     * @var list<class-string<\Hexa\Core\Middleware>>
     */
    private array $global = [
        // Middleware\VerifyCsrfToken::class,
    ];

    /**
     * Named middleware aliases for route-level protection.
     * Usage: Route::get('/path', $callback, ['auth'])
     *
     * @var array<string, class-string<\Hexa\Core\Middleware>>
     */
    private array $named = [
        'auth'  => Authenticate::class,
        'guest' => RedirectIfAuthenticated::class,
        // 'admin' => Middleware\AdminOnly::class,
    ];

    /**
     * @return list<class-string<\Hexa\Core\Middleware>>
     */
    public function getGlobalMiddlewares(): array
    {
        return $this->global;
    }

    /**
     * Resolve a middleware alias to its class name.
     * Accepts either a registered alias OR a fully-qualified class name.
     *
     * @param  string               $alias  Alias key or FQCN
     * @return class-string|null
     */
    public function resolveMiddleware(string $alias): ?string
    {
        return $this->named[$alias] ?? (class_exists($alias) ? $alias : null);
    }
}
