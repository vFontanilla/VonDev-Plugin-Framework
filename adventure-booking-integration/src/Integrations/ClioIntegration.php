<?php
/**
 * Clio integration adapter placeholder.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

final class ClioIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'clio';
    }

    public function is_available(): bool
    {
        return (bool) apply_filters('vondev_adventure_booking_integration_clio_available', false);
    }
}
