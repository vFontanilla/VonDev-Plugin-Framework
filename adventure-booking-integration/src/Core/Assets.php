<?php
/**
 * Asset registration and loading.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Assets
{
    public function enqueue_admin_assets(): void
    {
        wp_enqueue_style(
            'adventure-booking-integration-admin',
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_URL . 'assets/css/admin.css',
            [],
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION
        );

        wp_enqueue_script(
            'adventure-booking-integration-admin',
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_URL . 'assets/js/admin.js',
            ['jquery'],
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION,
            true
        );

        $this->localize('adventure-booking-integration-admin', 'admin');
    }

    public function enqueue_public_assets(): void
    {
        wp_enqueue_style(
            'adventure-booking-integration-public',
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_URL . 'assets/css/public.css',
            [],
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION
        );

        wp_enqueue_script(
            'adventure-booking-integration-public',
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_URL . 'assets/js/public.js',
            ['jquery'],
            VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION,
            true
        );

        $this->localize('adventure-booking-integration-public', 'public');
    }

    private function localize(string $handle, string $context): void
    {
        wp_localize_script(
            $handle,
            'VonDevAdventureBookingIntegration',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'context' => $context,
                'nonce' => wp_create_nonce('vondev_adventure_booking_integration'),
                'restUrl' => esc_url_raw(rest_url('adventure-booking-integration/v1')),
            ]
        );
    }
}
