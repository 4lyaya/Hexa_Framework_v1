<?php

declare(strict_types=1);

namespace Hexa\Tests\Unit\Domain;

use Hexa\App\ValueObjects\Money;
use PHPUnit\Framework\TestCase;

final class MoneyValueObjectTest extends TestCase
{
    public function test_add_same_currency(): void
    {
        $a = new Money(1000, 'USD');
        $b = new Money(500, 'USD');
        $this->assertSame(1500, $a->add($b)->cents);
    }

    public function test_subtract(): void
    {
        $a = new Money(1000, 'USD');
        $b = new Money(300, 'USD');
        $this->assertSame(700, $a->subtract($b)->cents);
    }

    public function test_subtract_below_zero_throws(): void
    {
        $this->expectException(\DomainException::class);
        (new Money(100, 'USD'))->subtract(new Money(200, 'USD'));
    }

    public function test_currency_mismatch_throws(): void
    {
        $this->expectException(\DomainException::class);
        (new Money(1000, 'USD'))->add(new Money(500, 'IDR'));
    }

    public function test_negative_amount_throws(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Money(-1, 'USD');
    }

    public function test_formatted_output(): void
    {
        $money = new Money(9999, 'USD');
        $this->assertSame('99.99 USD', $money->formatted());
    }
}
