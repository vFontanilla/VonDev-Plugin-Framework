<?php
/**
 * Contract for event listeners.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface ListenerInterface
{
    public function handle(EventInterface $event): void;
}
