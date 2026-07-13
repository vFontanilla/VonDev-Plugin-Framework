<?php
/**
 * Contract for optional plugin integrations.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface IntegrationInterface
{
    public function is_available(): bool;

    public function register(): void;
}
