<?php
/**
 * Contract for framework events.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface EventInterface
{
    public function name(): string;
}
