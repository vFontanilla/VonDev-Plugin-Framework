<?php
/**
 * Simple synchronous event dispatcher.
 *
 * @package VonDev\AdventureBookingIntegration\Events
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Events;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Interfaces\EventInterface;
use VonDev\AdventureBookingIntegration\Interfaces\ListenerInterface;

final class EventDispatcher
{
    /**
     * @param array<class-string<EventInterface>, array<int, class-string<ListenerInterface>|ListenerInterface>> $listeners
     */
    public function __construct(private readonly array $listeners = [])
    {
    }

    public function dispatch(EventInterface $event): void
    {
        $event_listeners = $this->listeners[$event::class] ?? [];

        foreach ($event_listeners as $listener) {
            $instance = is_string($listener) ? new $listener() : $listener;

            if (! $instance instanceof ListenerInterface) {
                Logger::error('Invalid event listener.', ['event' => $event->name()]);
                continue;
            }

            $instance->handle($event);
        }

        do_action('vondev_adventure_booking_integration_event_dispatched', $event);
    }
}
