<?php

declare(strict_types=1);

use Hexa\Core\EventDispatcher;
use Hexa\App\Domain\Events\UserCreated;
use Hexa\App\Domain\Events\UserActivated;
use Hexa\App\Domain\Listeners\SendWelcomeEmailListener;

/**
 * bootstrap/events.php — Domain Event → Listener registrations.
 *
 * Register all event listeners here.
 * The EventDispatcher resolves listeners at dispatch time.
 *
 * Loaded in: public/index.php after Application is booted.
 *
 * Syntax:
 *   EventDispatcher::listen(EventClass::class, ListenerClass::class);
 *   EventDispatcher::listen(EventClass::class, static function($event) { ... });
 */

// ── User events ──────────────────────────────────────────────────────────────
EventDispatcher::listen(UserCreated::class, SendWelcomeEmailListener::class);

// EventDispatcher::listen(UserCreated::class, CreateDefaultSettingsListener::class);
// EventDispatcher::listen(UserActivated::class, SendActivationConfirmationListener::class);
