<?php

declare(strict_types=1);

namespace Hexa\App\ValueObjects;

use Hexa\Core\ValueObject;

/**
 * Money value object — amount stored as integer cents to avoid float errors.
 *
 * Usage:
 *   $price = new Money(9999, 'USD');  // $99.99
 *   $total = $price->add(new Money(500, 'USD'));
 *   echo $total->formatted(); // "$104.99"
 */
final class Money extends ValueObject
{
    public function __construct(
        public readonly int    $cents,
        public readonly string $currency,
    ) {
        $this->validate();
    }

    protected function validate(): void
    {
        if ($this->cents < 0) {
            throw new \InvalidArgumentException("Money amount cannot be negative.");
        }
        if (strlen($this->currency) !== 3) {
            throw new \InvalidArgumentException("Currency must be a 3-letter ISO code.");
        }
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->cents + $other->cents, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);
        $result = $this->cents - $other->cents;
        if ($result < 0) throw new \DomainException("Cannot subtract: result is negative.");
        return new self($result, $this->currency);
    }

    public function multiply(float $factor): self
    {
        return new self((int) round($this->cents * $factor), $this->currency);
    }

    public function formatted(): string
    {
        return number_format($this->cents / 100, 2) . ' ' . $this->currency;
    }

    public function isGreaterThan(self $other): bool
    {
        $this->assertSameCurrency($other);
        return $this->cents > $other->cents;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new \DomainException(
                "Currency mismatch: {$this->currency} vs {$other->currency}"
            );
        }
    }

    public function __toString(): string { return $this->formatted(); }
}
