<?php

declare(strict_types=1);

namespace Hexa\Tests\Unit\Domain;

use Hexa\App\Domain\Entities\UserEntity;
use Hexa\App\Domain\Events\UserCreated;
use Hexa\App\Domain\Events\UserActivated;
use Hexa\App\Enums\UserStatus;
use Hexa\App\ValueObjects\Email;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for UserEntity — pure domain logic, no DB.
 */
final class UserEntityTest extends TestCase
{
    // ── register() ──────────────────────────────────────────────────────────

    public function test_register_creates_pending_user(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');

        $this->assertSame('Akmal', $user->getName());
        $this->assertSame('akmal@hexa.dev', $user->getEmailString());
        $this->assertSame(UserStatus::Pending, $user->getStatus());
        $this->assertNull($user->id);
        $this->assertFalse($user->isActive());
    }

    public function test_register_records_user_created_event(): void
    {
        $user   = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $events = $user->pullEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(UserCreated::class, $events[0]);
        $this->assertSame($user, $events[0]->user);
    }

    public function test_pull_events_clears_the_queue(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $user->pullEvents();

        $this->assertEmpty($user->pullEvents());
    }

    // ── activate() ──────────────────────────────────────────────────────────

    public function test_activate_transitions_to_active(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $user->pullEvents(); // clear UserCreated

        $user->activate();

        $this->assertSame(UserStatus::Active, $user->getStatus());
        $this->assertTrue($user->isActive());
    }

    public function test_activate_records_user_activated_event(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $user->pullEvents(); // clear UserCreated

        $user->activate();
        $events = $user->pullEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(UserActivated::class, $events[0]);
    }

    public function test_activate_throws_if_already_active(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $user->activate();

        $this->expectException(\DomainException::class);
        $user->activate(); // second activation must throw
    }

    // ── rename() ────────────────────────────────────────────────────────────

    public function test_rename_changes_the_name(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');
        $user->rename('Reza');

        $this->assertSame('Reza', $user->getName());
    }

    public function test_rename_rejects_empty_name(): void
    {
        $user = UserEntity::register('Akmal', 'akmal@hexa.dev');

        $this->expectException(\InvalidArgumentException::class);
        $user->rename('   ');
    }
}
