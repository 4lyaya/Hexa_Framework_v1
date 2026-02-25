<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * Command — CQRS write-side marker.
 *
 * Commands represent an intent to change state.
 * They carry the data needed to perform the change.
 * Commands should be handled by exactly one CommandHandler.
 *
 * Naming convention: imperative verb — CreateUser, PlaceOrder, CancelInvoice
 *
 * Usage:
 *   class CreateUserCommand extends Command
 *   {
 *       public function __construct(
 *           public readonly string $name,
 *           public readonly string $email,
 *       ) {}
 *   }
 */
abstract class Command {}
