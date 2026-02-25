<?php

declare(strict_types=1);

use Hexa\Core\Application;
use Hexa\App\Contracts\Repository\UserRepositoryInterface;
use Hexa\App\Contracts\Service\PaymentServiceInterface;
use Hexa\App\Repositories\UserRepository;

/**
 * bootstrap/bindings.php — Dependency Injection container bindings.
 *
 * This file is the single source of truth for how interfaces are resolved.
 * Change the concrete implementation here to swap out the entire persistence
 * layer without touching any business logic code.
 *
 * Loaded in: public/index.php after Application is booted.
 */

$container = Application::$app->container;

// ── Repositories ────────────────────────────────────────────────────────────
$container->singleton(
    UserRepositoryInterface::class,
    fn() => new UserRepository()
);

// ── Services (uncomment when concrete implementations are created) ───────────
// $container->singleton(
//     PaymentServiceInterface::class,
//     fn() => new \Hexa\App\Infrastructure\External\Clients\StripeClient(
//         apiKey: env('STRIPE_SECRET_KEY'),
//     )
// );

// ── CQRS Handler bindings (auto-resolved by convention unless customised) ────
// $container->bind(
//     \Hexa\App\UseCases\Handlers\User\CreateUserHandler::class,
//     fn($c) => new \Hexa\App\UseCases\Handlers\User\CreateUserHandler(
//         users: $c->make(UserRepositoryInterface::class),
//     )
// );
