<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Events;

use Hexa\Core\DomainEvent;
use Hexa\App\Domain\Entities\UserEntity;

/**
 * Fired when a new UserEntity is registered via UserEntity::register().
 * Listeners: SendWelcomeEmailListener, CreateDefaultSettingsListener, etc.
 */
final class UserCreated extends DomainEvent
{
    public function __construct(
        public readonly UserEntity $user,
    ) {
        parent::__construct();
    }
}
