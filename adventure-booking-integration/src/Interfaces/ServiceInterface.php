<?php
/**
 * Contract for bootable services.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface ServiceInterface
{
    public function register(): void;
}
