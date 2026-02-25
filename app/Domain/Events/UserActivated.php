<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Events;

use Hexa\Core\DomainEvent;
use Hexa\App\Domain\Entities\UserEntity;

/**
 * Fired when UserEntity::activate() is called successfully.
 */
final class UserActivated extends DomainEvent
{
    public function __construct(
        public readonly UserEntity $user,
    ) {
        parent::__construct();
    }
}
