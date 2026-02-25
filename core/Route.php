<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * Static facade to the Router instance.
 *
 * Usage:
 *   Route::get('/path', [Controller::class, 'method'], ['auth'], 'route.name');
 *   Route::resource('/tasks', TaskController::class);  // auto-names: tasks.index, tasks.store, etc.
 *   route('tasks.show', ['id' => 5]);                  // → /tasks/5  (via helper in Helpers.php)
 */
class Route
{
    protected static Router $router;

    public static function setRouter(Router $router): void
    {
        self::$router = $router;
    }

    public static function getRouter(): Router
    {
        return self::$router;
    }

    public static function get(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        self::$router->get($path, $callback, $middlewares, $name);
    }

    public static function post(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        self::$router->post($path, $callback, $middlewares, $name);
    }

    public static function put(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        self::$router->put($path, $callback, $middlewares, $name);
    }

    public static function patch(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        self::$router->patch($path, $callback, $middlewares, $name);
    }

    public static function delete(string $path, mixed $callback, array $middlewares = [], ?string $name = null): void
    {
        self::$router->delete($path, $callback, $middlewares, $name);
    }

    public static function resource(string $path, string $controller, array $middlewares = []): void
    {
        self::$router->resource($path, $controller, $middlewares);
    }
}
