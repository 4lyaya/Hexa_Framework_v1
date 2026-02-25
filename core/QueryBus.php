<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * QueryBus — routes Queries to their Handlers.
 *
 * Same convention as CommandBus:
 *   GetUserByIdQuery → GetUserByIdHandler
 *
 * Usage:
 *   $user = QueryBus::ask(new GetUserByIdQuery(1));
 */
final class QueryBus
{
    /** @var array<class-string<Query>, class-string> */
    private static array $handlers = [];

    private function __construct() {}

    public static function register(string $query, string $handler): void
    {
        self::$handlers[$query] = $handler;
    }

    public static function ask(Query $query): mixed
    {
        $queryClass = $query::class;

        if (isset(self::$handlers[$queryClass])) {
            $handlerClass = self::$handlers[$queryClass];
            return Application::$app->container->make($handlerClass)->handle($query);
        }

        // Convention: GetUserByIdQuery → GetUserByIdHandler
        $handlerClass = str_replace(
            ['Queries\\', 'Query'],
            ['Handlers\\', 'Handler'],
            $queryClass
        );

        if (!class_exists($handlerClass)) {
            throw new \RuntimeException(
                "No handler found for [{$queryClass}]. "
                . "Create [{$handlerClass}] or call QueryBus::register()."
            );
        }

        return Application::$app->container->make($handlerClass)->handle($query);
    }
}
