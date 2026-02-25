<?php

declare(strict_types=1);

namespace Hexa\App\Rules;

use Hexa\App\Contracts\Repository\UserRepositoryInterface;

/**
 * UniqueEmailRule — validates that an email isn't already in the database.
 *
 * Designed to be used independently from FormRequest for complex scenarios:
 *
 *   $rule = new UniqueEmailRule(new UserRepository());
 *   if (!$rule->passes($email)) {
 *       throw new ValidationException(['email' => [$rule->message()]]);
 *   }
 */
final class UniqueEmailRule
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly ?int $exceptId = null,  // for update: ignore own record
    ) {}

    public function passes(string $email): bool
    {
        $existing = $this->users->findByEmail($email);

        if ($existing === null) return true;
        if ($this->exceptId !== null && $existing->id === $this->exceptId) return true;

        return false;
    }

    public function message(): string
    {
        return 'This email address is already registered.';
    }
}
