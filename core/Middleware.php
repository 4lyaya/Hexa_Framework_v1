<?php

declare(strict_types=1);

namespace Hexa\Core;

interface Middleware
{
    /**
     * Handle an incoming request.
     * Call $next($request) to pass to the next middleware.
     * Or redirect / abort to stop the chain.
     */
    public function handle(Request $request): void;
}
