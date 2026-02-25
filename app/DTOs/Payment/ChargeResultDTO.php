<?php

declare(strict_types=1);

namespace Hexa\App\DTOs\Payment;

use Hexa\Core\DTO;
use Hexa\App\ValueObjects\Money;

final class ChargeResultDTO extends DTO
{
    public function __construct(
        public readonly string $chargeId,
        public readonly Money  $amount,
        public readonly bool   $success,
        public readonly string $message = '',
    ) {}
}
