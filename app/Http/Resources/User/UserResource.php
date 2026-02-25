<?php

declare(strict_types=1);

namespace Hexa\App\Http\Resources\User;

use Hexa\App\Domain\Entities\UserEntity;

/**
 * UserResource — transforms UserEntity into a consistent JSON structure.
 *
 * Keeps the JSON contract stable even if the domain model changes.
 * Sensitive fields (password_hash, etc.) are never exposed.
 *
 * Usage:
 *   return $this->json(UserResource::make($user));
 *   return $this->json(UserResource::collection($users));
 */
final class UserResource
{
    private function __construct(private readonly UserEntity $user) {}

    public static function make(UserEntity $user): self
    {
        return new self($user);
    }

    /** @param UserEntity[] $users */
    public static function collection(array $users): array
    {
        return array_map(fn($u) => (new self($u))->toArray(), $users);
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->user->id,
            'name'       => $this->user->getName(),
            'email'      => $this->user->getEmailString(),
            'status'     => $this->user->getStatus()->value,
            'status_label' => $this->user->getStatus()->label(),
            'created_at' => $this->user->createdAt->format(\DateTimeInterface::ATOM),
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
