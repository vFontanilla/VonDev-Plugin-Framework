<?php
/**
 * Logs framework boot events.
 *
 * @package VonDev\Plugin\Listeners
 */

declare(strict_types=1);

namespace VonDev\Plugin\Listeners;

use VonDev\Plugin\Core\Logger;
use VonDev\Plugin\Events\FrameworkBooted;
use VonDev\Plugin\Interfaces\EventInterface;
use VonDev\Plugin\Interfaces\ListenerInterface;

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
