<?php

declare(strict_types=1);

namespace Hexa\Core;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\EventDispatcher\ListenerProviderInterface;
use Psr\EventDispatcher\StoppableEventInterface;

/**
 * EventDispatcher — PSR-14 compatible domain event bus.
 *
 * Used to dispatch domain events between layers without tight coupling.
 * Events flow: Domain → Dispatcher → Listeners → Side Effects
 *
 * Usage:
 *   EventDispatcher::dispatch(new UserCreated($user));
 *   EventDispatcher::listen(UserCreated::class, SendWelcomeEmailListener::class);
 */
final class EventDispatcher implements EventDispatcherInterface, ListenerProviderInterface
{
    /** @var array<class-string, list<callable|class-string>> */
    private static array $listeners = [];

    private static ?self $instance = null;

    private function __construct() {}

    public static function getInstance(): self
    {
        return self::$instance ??= new self();
    }

    /**
     * Register a listener for an event class.
     *
     * @param class-string          $eventClass
     * @param callable|class-string $listener    Callable or class with __invoke / handle()
     */
    public static function listen(string $eventClass, callable|string $listener): void
    {
        self::$listeners[$eventClass][] = $listener;
    }

    /**
     * Dispatch a domain event and invoke all registered listeners.
     */
    public function dispatch(object $event): object
    {
        $listeners = $this->getListenersForEvent($event);

        foreach ($listeners as $listener) {
            if ($event instanceof StoppableEventInterface && $event->isPropagationStopped()) {
                break;
            }

            if (is_string($listener)) {
                $listener = new $listener();
            }

            if (is_callable($listener)) {
                $listener($event);
            } elseif (method_exists($listener, 'handle')) {
                $listener->handle($event);
            }
        }

        return $event;
    }

    /**
     * Static shortcut for dispatching.
     */
    public static function fire(object $event): void
    {
        self::getInstance()->dispatch($event);
    }

    /** @return iterable<callable|string> */
    public function getListenersForEvent(object $event): iterable
    {
        return self::$listeners[$event::class] ?? [];
    }

    /** Flush all registered listeners (useful in tests). */
    public static function flush(): void
    {
        self::$listeners = [];
    }
}
