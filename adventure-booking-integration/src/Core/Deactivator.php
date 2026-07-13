<?php
/**
 * Plugin deactivation tasks.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Deactivator
{
    public static function deactivate(): void
    {
        wp_clear_scheduled_hook('vondev_adventure_booking_integration_cleanup');
        flush_rewrite_rules();
    }
}
