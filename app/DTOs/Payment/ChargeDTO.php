<?php

declare(strict_types=1);

namespace Hexa\App\DTOs\Payment;

use Hexa\Core\DTO;
use Hexa\App\ValueObjects\Money;

final class ChargeDTO extends DTO
{
    public function __construct(
        public readonly Money  $amount,
        public readonly string $paymentToken,
        public readonly string $description,
        public readonly string $customerEmail,
    ) {}
}
