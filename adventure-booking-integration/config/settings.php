<?php
/**
 * Settings page configuration.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

return [
    'option_group' => 'vondev_adventure_booking_integration',
    'option_name' => 'vondev_adventure_booking_integration_options',
    'page' => 'adventure-booking-integration',
    'sections' => [
        [
            'id' => 'general',
            'title' => __('General', 'adventure-booking-integration'),
            'description' => __('Baseline settings for Adventure Booking Integration modules.', 'adventure-booking-integration'),
            'fields' => [
                [
                    'id' => 'debug_mode',
                    'label' => __('Debug mode', 'adventure-booking-integration'),
                    'type' => 'checkbox',
                    'description' => __('Enable extra diagnostics while developing.', 'adventure-booking-integration'),
                    'default' => false,
                ],
                [
                    'id' => 'log_level',
                    'label' => __('Log level', 'adventure-booking-integration'),
                    'type' => 'select',
                    'description' => __('Choose the minimum level for integration logs.', 'adventure-booking-integration'),
                    'default' => 'error',
                    'options' => [
                        'error' => __('Errors only', 'adventure-booking-integration'),
                        'info' => __('Info and errors', 'adventure-booking-integration'),
                    ],
                ],
                [
                    'id' => 'notification_email',
                    'label' => __('Notification email', 'adventure-booking-integration'),
                    'type' => 'email',
                    'description' => __('Default email address for integration notifications.', 'adventure-booking-integration'),
                    'default' => get_option('admin_email'),
                ],
            ],
        ],
        [
            'id' => 'google_sheets',
            'title' => __('Google Sheets Integration', 'adventure-booking-integration'),
            'description' => __('Send integration events to Google Sheets through a Google Apps Script web app.', 'adventure-booking-integration'),
            'fields' => [
                [
                    'id' => 'google_sheets_enabled',
                    'label' => __('Enable Google Sheets', 'adventure-booking-integration'),
                    'type' => 'checkbox',
                    'description' => __('Allow Adventure Booking Integration modules to send payloads to Google Sheets.', 'adventure-booking-integration'),
                    'default' => false,
                ],
                [
                    'id' => 'google_sheets_apps_script_url',
                    'label' => __('Apps Script URL', 'adventure-booking-integration'),
                    'type' => 'url',
                    'description' => __('Paste the deployed Google Apps Script /exec URL.', 'adventure-booking-integration'),
                    'default' => '',
                ],
                [
                    'id' => 'google_sheets_webhook_secret',
                    'label' => __('Webhook Secret', 'adventure-booking-integration'),
                    'type' => 'text',
                    'description' => __('Shared secret that the Apps Script must validate before appending rows.', 'adventure-booking-integration'),
                    'default' => '',
                ],
                [
                    'id' => 'google_sheets_tracked_product_ids',
                    'label' => __('Tracked Product IDs', 'adventure-booking-integration'),
                    'type' => 'textarea',
                    'description' => __('Only WooCommerce orders containing these product or variation IDs will sync. Separate IDs with commas, spaces, or new lines.', 'adventure-booking-integration'),
                    'default' => "272356\n272345\n272358\n272360\n272361\n272364\n272362\n272363\n273327",
                ],
            ],
        ],
    ],
];
