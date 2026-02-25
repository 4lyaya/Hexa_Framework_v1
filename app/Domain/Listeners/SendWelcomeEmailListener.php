<?php

declare(strict_types=1);

namespace Hexa\App\Domain\Listeners;

use Hexa\App\Domain\Events\UserCreated;

/**
 * Sends a welcome email when a new user is created.
 *
 * Registered in: bootstrap/events.php
 *   EventDispatcher::listen(UserCreated::class, SendWelcomeEmailListener::class);
 *
 * The listener is resolved from the container so it can have dependencies.
 */
final class SendWelcomeEmailListener
{
    public function handle(UserCreated $event): void
    {
        // TODO: inject MailerInterface and send welcome email
        // $this->mailer->send(new WelcomeMail($event->user));
        error_log("[Event] UserCreated → SendWelcomeEmail for {$event->user->getEmailString()}");
    }
}
