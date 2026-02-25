<?php

declare(strict_types=1);

namespace Hexa\Tests\Unit\Domain;

use Hexa\App\ValueObjects\Email;
use PHPUnit\Framework\TestCase;

final class EmailValueObjectTest extends TestCase
{
    public function test_valid_email_is_accepted(): void
    {
        $email = new Email('Test@Example.COM');
        $this->assertSame('test@example.com', $email->value);
    }

    public function test_invalid_email_throws(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Email('not-an-email');
    }

    public function test_equality(): void
    {
        $a = new Email('akmal@hexa.dev');
        $b = new Email('AKMAL@HEXA.DEV');
        $this->assertTrue($a->equals($b));
    }
}
