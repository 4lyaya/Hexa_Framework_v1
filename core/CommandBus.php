<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * CommandBus — routes Commands to their Handlers.
 *
 * Handlers are registered via ::register() or resolved automatically
 * from the Container using the convention:
 *   CreateUserCommand → CreateUserHandler
 *
 * Usage:
 *   CommandBus::dispatch(new CreateUserCommand('Akmal', 'akmal@hexa.dev'));
 */
final class CommandBus
{
    /** @var array<class-string<Command>, class-string> */
    private static array $handlers = [];

    private function __construct() {}

    /**
     * Register a command → handler mapping explicitly.
     *
     * @param class-string<Command> $command
     * @param class-string          $handler
     */
    public static function register(string $command, string $handler): void
    {
        self::$handlers[$command] = $handler;
    }

    /**
     * Dispatch a command to its handler and return the result.
     */
    public static function dispatch(Command $command): mixed
    {
        $commandClass = $command::class;

        // Explicit mapping
        if (isset(self::$handlers[$commandClass])) {
            $handlerClass = self::$handlers[$commandClass];
            return Application::$app->container->make($handlerClass)->handle($command);
        }

        // Convention: CreateUserCommand → CreateUserHandler
        $handlerClass = str_replace(
            ['Commands\\', 'Command'],
            ['Handlers\\', 'Handler'],
            $commandClass
        );

        if (!class_exists($handlerClass)) {
            throw new \RuntimeException(
                "No handler found for [{$commandClass}]. "
                . "Create [{$handlerClass}] or call CommandBus::register()."
            );
        }

        return Application::$app->container->make($handlerClass)->handle($command);
    }
}
