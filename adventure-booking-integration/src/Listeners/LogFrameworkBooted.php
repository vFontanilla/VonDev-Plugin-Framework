<?php
/**
 * Logs framework boot events.
 *
 * @package VonDev\AdventureBookingIntegration\Listeners
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Listeners;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Events\FrameworkBooted;
use VonDev\AdventureBookingIntegration\Interfaces\EventInterface;
use VonDev\AdventureBookingIntegration\Interfaces\ListenerInterface;

final class LogFrameworkBooted implements ListenerInterface
{
    public function handle(EventInterface $event): void
    {
        if (! $event instanceof FrameworkBooted) {
            return;
        }

        Logger::info('Framework booted event dispatched.', ['version' => $event->version()]);
    }
}
