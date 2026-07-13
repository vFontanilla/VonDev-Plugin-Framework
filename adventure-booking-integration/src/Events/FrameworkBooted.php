<?php
/**
 * Event fired after the framework hook loader runs.
 *
 * @package VonDev\AdventureBookingIntegration\Events
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Events;

use VonDev\AdventureBookingIntegration\Interfaces\EventInterface;

final class FrameworkBooted implements EventInterface
{
    public function __construct(private readonly string $version)
    {
    }

    public function name(): string
    {
        return 'framework.booted';
    }

    public function version(): string
    {
        return $this->version;
    }
}
