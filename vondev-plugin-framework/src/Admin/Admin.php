<?php
/**
 * Admin area registration.
 *
 * @package VonDev\Plugin\Admin
 */

declare(strict_types=1);

namespace VonDev\Plugin\Admin;

use VonDev\Plugin\Core\SettingsBuilder;
use VonDev\Plugin\Core\TemplateLoader;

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
            __('Platform Integration', 'vondev-plugin-framework'),
            __('Platform Integration', 'vondev-plugin-framework'),
            'manage_options',
            'vondev-plugin-framework',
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
