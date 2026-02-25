<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * Action — base class for single-responsibility action classes.
 *
 * Actions encapsulate one specific business operation.
 * They receive a DTO (or primitive values), perform the operation,
 * and return a result.
 *
 * Differences from UseCases:
 *   - Actions are simpler, single-step operations.
 *   - UseCases (CQRS) orchestrate multiple actions/repositories.
 *
 * Usage:
 *   class CreateInvoiceAction extends Action
 *   {
 *       public function execute(CreateInvoiceDTO $dto): Invoice
 *       {
 *           // validate → create → fire event → return
 *       }
 *   }
 *
 *   $invoice = app()->make(CreateInvoiceAction::class)->execute($dto);
 */
abstract class Action
{
    abstract public function execute(mixed ...$args): mixed;
}
