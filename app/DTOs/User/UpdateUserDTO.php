<?php

declare(strict_types=1);

namespace Hexa\App\DTOs\User;

use Hexa\Core\DTO;

final class UpdateUserDTO extends DTO
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $email = null,
    ) {}
}
