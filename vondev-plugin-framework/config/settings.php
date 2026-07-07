<?php
/**
 * Settings page configuration.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

return [
    'option_group' => 'vondev_plugin_framework',
    'option_name' => 'vondev_plugin_framework_options',
    'page' => 'vondev-plugin-framework',
    'sections' => [
        [
            'id' => 'general',
            'title' => __('General', 'vondev-plugin-framework'),
            'description' => __('Baseline settings for Platform Integration modules.', 'vondev-plugin-framework'),
            'fields' => [
                [
                    'id' => 'debug_mode',
                    'label' => __('Debug mode', 'vondev-plugin-framework'),
                    'type' => 'checkbox',
                    'description' => __('Enable extra diagnostics while developing.', 'vondev-plugin-framework'),
                    'default' => false,
                ],
                [
                    'id' => 'log_level',
                    'label' => __('Log level', 'vondev-plugin-framework'),
                    'type' => 'select',
                    'description' => __('Choose the minimum level for integration logs.', 'vondev-plugin-framework'),
                    'default' => 'error',
                    'options' => [
                        'error' => __('Errors only', 'vondev-plugin-framework'),
                        'info' => __('Info and errors', 'vondev-plugin-framework'),
                    ],
                ],
                [
                    'id' => 'notification_email',
                    'label' => __('Notification email', 'vondev-plugin-framework'),
                    'type' => 'email',
                    'description' => __('Default email address for integration notifications.', 'vondev-plugin-framework'),
                    'default' => get_option('admin_email'),
                ],
            ],
        ],
        [
            'id' => 'google_sheets',
            'title' => __('Google Sheets Integration', 'vondev-plugin-framework'),
            'description' => __('Send integration events to Google Sheets through a Google Apps Script web app.', 'vondev-plugin-framework'),
            'fields' => [
                [
                    'id' => 'google_sheets_enabled',
                    'label' => __('Enable Google Sheets', 'vondev-plugin-framework'),
                    'type' => 'checkbox',
                    'description' => __('Allow Platform Integration modules to send payloads to Google Sheets.', 'vondev-plugin-framework'),
                    'default' => false,
                ],
                [
                    'id' => 'google_sheets_apps_script_url',
                    'label' => __('Apps Script URL', 'vondev-plugin-framework'),
                    'type' => 'url',
                    'description' => __('Paste the deployed Google Apps Script /exec URL.', 'vondev-plugin-framework'),
                    'default' => '',
                ],
                [
                    'id' => 'google_sheets_webhook_secret',
                    'label' => __('Webhook Secret', 'vondev-plugin-framework'),
                    'type' => 'text',
                    'description' => __('Shared secret that the Apps Script must validate before appending rows.', 'vondev-plugin-framework'),
                    'default' => '',
                ],
                [
                    'id' => 'google_sheets_tracked_product_ids',
                    'label' => __('Tracked Product IDs', 'vondev-plugin-framework'),
                    'type' => 'textarea',
                    'description' => __('Only WooCommerce orders containing these product or variation IDs will sync. Separate IDs with commas, spaces, or new lines.', 'vondev-plugin-framework'),
                    'default' => "272356\n272345\n272358\n272360\n272361\n272364\n272362\n272363\n273327",
                ],
            ],
        ],
    ],
];
