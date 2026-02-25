<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Entities;

use Hexa\App\Enums\UserStatus;
use Hexa\App\ValueObjects\Email;
use Hexa\Core\DomainEvent;
use Hexa\App\Domain\Events\UserCreated;
use Hexa\App\Domain\Events\UserActivated;

/**
 * UserEntity — Rich domain model with embedded business logic.
 *
 * This is NOT an Eloquent/DB model. It holds behaviour and invariants.
 * Persistence is handled by UserRepository, which maps DB rows ↔ entity.
 *
 * Rules enforced here:
 *  - Email must be a valid Email value object.
 *  - Status transitions must go through explicit methods.
 *  - Domain events are recorded and dispatched by the repository.
 */
final class UserEntity
{
    /** @var DomainEvent[] */
    private array $domainEvents = [];

    public function __construct(
        public readonly int|null $id,
        private string           $name,
        private Email            $email,
        private UserStatus       $status = UserStatus::Pending,
        public readonly \DateTimeImmutable $createdAt = new \DateTimeImmutable(),
    ) {}

    // -----------------------------------------------------------------------
    // Factory
    // -----------------------------------------------------------------------

    /** Create a brand-new user (records UserCreated event). */
    public static function register(string $name, string $email): self
    {
        $entity = new self(
            id:     null,
            name:   $name,
            email:  new Email($email),
            status: UserStatus::Pending,
        );

        $entity->record(new UserCreated($entity));
        return $entity;
    }

    // -----------------------------------------------------------------------
    // Behaviour
    // -----------------------------------------------------------------------

    /** Activate a pending user (records UserActivated event). */
    public function activate(): void
    {
        if ($this->status === UserStatus::Active) {
            throw new \DomainException("User [{$this->id}] is already active.");
        }

        $this->status = UserStatus::Active;
        $this->record(new UserActivated($this));
    }

    public function rename(string $name): void
    {
        if (empty(trim($name))) {
            throw new \InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $name;
    }

    public function changeEmail(string $email): void
    {
        $this->email = new Email($email);
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    // -----------------------------------------------------------------------
    // Accessors
    // -----------------------------------------------------------------------

    public function getName(): string        { return $this->name; }
    public function getEmail(): Email        { return $this->email; }
    public function getEmailString(): string { return $this->email->value; }
    public function getStatus(): UserStatus  { return $this->status; }

    // -----------------------------------------------------------------------
    // Domain Events
    // -----------------------------------------------------------------------

    private function record(DomainEvent $event): void
    {
        $this->domainEvents[] = $event;
    }

    /** @return DomainEvent[] */
    public function pullEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];
        return $events;
    }

    // -----------------------------------------------------------------------
    // Serialization (for Repository → DB mapping)
    // -----------------------------------------------------------------------

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email->value,
            'status'     => $this->status->value,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
        ];
    }
}
