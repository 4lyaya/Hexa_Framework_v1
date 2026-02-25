<?php

declare(strict_types=1);

namespace Hexa\App\Enums;

/**
 * UserStatus — replaces magic strings with type-safe enum values.
 *
 * Usage:
 *   UserStatus::Active->value   → 'active'
 *   UserStatus::from('active')  → UserStatus::Active
 *   $user->status === UserStatus::Pending
 */
enum UserStatus: string
{
    case Pending  = 'pending';
    case Active   = 'active';
    case Suspended = 'suspended';
    case Deleted  = 'deleted';

    public function label(): string
    {
        return match($this) {
            self::Pending   => 'Pending Activation',
            self::Active    => 'Active',
            self::Suspended => 'Suspended',
            self::Deleted   => 'Deleted',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    /** @return self[] */
    public static function transitional(): array
    {
        return [self::Pending, self::Active, self::Suspended];
    }
}
