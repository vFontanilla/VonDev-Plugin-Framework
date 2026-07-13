<?php
/**
 * Plugin activation tasks.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Activator
{
    public static function activate(): void
    {
        if (! Compatibility::passes()) {
            if (! function_exists('deactivate_plugins')) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
            }

            deactivate_plugins(VONDEV_ADVENTURE_BOOKING_INTEGRATION_BASENAME);
            wp_die(esc_html(Compatibility::message()));
        }

        update_option('vondev_adventure_booking_integration_version', VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION);
        update_option('vondev_adventure_booking_integration_activated_at', time());
        flush_rewrite_rules();
    }
}
