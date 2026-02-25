<?php

declare(strict_types=1);

namespace Hexa\App\Contracts\Service;

use Hexa\App\DTOs\Payment\ChargeDTO;
use Hexa\App\DTOs\Payment\ChargeResultDTO;

/**
 * Contract for external payment gateway adapters.
 * Concrete impl: app/Infrastructure/External/Clients/StripeClient.php
 */
interface PaymentServiceInterface
{
    public function charge(ChargeDTO $dto): ChargeResultDTO;
    public function refund(string $chargeId, int $amountCents): bool;
}
