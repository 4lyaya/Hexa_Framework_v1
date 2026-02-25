<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Specifications;

use Hexa\App\Domain\Entities\UserEntity;

/**
 * Specification — encapsulates a single business rule as a testable object.
 *
 * Usage:
 *   $spec = new UserIsEligibleForDiscountSpec();
 *   if ($spec->isSatisfiedBy($user)) { ... }
 *
 * Specifications can be composed:
 *   $combined = $spec1->and($spec2)->and($spec3);
 */
final class UserIsEligibleForDiscountSpec
{
    private const MIN_ACCOUNT_DAYS = 30;

    public function isSatisfiedBy(UserEntity $user): bool
    {
        $daysSinceCreation = $user->createdAt->diff(new \DateTimeImmutable())->days;

        return $user->isActive()
            && $daysSinceCreation >= self::MIN_ACCOUNT_DAYS;
    }
}
