<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('vondev_adventure_booking_integration_version');
