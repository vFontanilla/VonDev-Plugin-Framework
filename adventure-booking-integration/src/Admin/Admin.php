<?php
/**
 * Admin area registration.
 *
 * @package VonDev\AdventureBookingIntegration\Admin
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Admin;

use VonDev\AdventureBookingIntegration\Core\SettingsBuilder;
use VonDev\AdventureBookingIntegration\Core\TemplateLoader;

final class Admin
{
    public function __construct(
        private readonly TemplateLoader $templates,
        private readonly SettingsBuilder $settings_builder
    ) {
    }

    public function register_menu(): void
    {
        add_options_page(
            __('Adventure Booking Integration', 'adventure-booking-integration'),
            __('Adventure Booking Integration', 'adventure-booking-integration'),
            'manage_options',
            'adventure-booking-integration',
            [$this, 'render_settings_page']
        );
    }

    public function render_settings_page(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $this->templates->render(
            'admin-settings',
            [
                'settings_builder' => $this->settings_builder,
            ]
        );
    }
}
