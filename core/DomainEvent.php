<?php

declare(strict_types=1);

namespace Hexa\Core;

/**
 * DomainEvent — base class for all domain events.
 *
 * Domain events represent something that happened in the domain.
 * They are immutable and carry the data needed by listeners.
 *
 * Convention: past tense — UserCreated, OrderPlaced, InvoicePaid
 */
abstract class DomainEvent
{
    public readonly \DateTimeImmutable $occurredAt;
    public readonly string             $eventId;

    public function __construct()
    {
        $this->occurredAt = new \DateTimeImmutable();
        $this->eventId    = \sprintf('%s-%s', static::class, \uniqid('', true));
    }

    /** The name of the event, used for logging/debugging. */
    public function eventName(): string
    {
        return (new \ReflectionClass($this))->getShortName();
    }
}
