<?php

declare(strict_types=1);

/**
 * config/cqrs.php — CQRS bus configuration.
 *
 * Explicit command → handler mappings.
 * If empty, the bus resolves by naming convention:
 *   CreateUserCommand → CreateUserHandler
 *
 * Usage: config('cqrs.commands')
 */
return [

    'commands' => [
        // \Hexa\App\UseCases\Commands\User\CreateUserCommand::class
        //     => \Hexa\App\UseCases\Handlers\User\CreateUserHandler::class,
    ],

    'queries' => [
        // \Hexa\App\UseCases\Queries\User\GetUserByIdQuery::class
        //     => \Hexa\App\UseCases\Handlers\User\GetUserByIdHandler::class,
    ],

];
