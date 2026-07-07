<?php
/**
 * Asset registration and loading.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class Assets
{
    public function enqueue_admin_assets(): void
    {
        wp_enqueue_style(
            'vondev-plugin-framework-admin',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/css/admin.css',
            [],
            VONDEV_PLUGIN_FRAMEWORK_VERSION
        );

        wp_enqueue_script(
            'vondev-plugin-framework-admin',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/js/admin.js',
            ['jquery'],
            VONDEV_PLUGIN_FRAMEWORK_VERSION,
            true
        );

        $this->localize('vondev-plugin-framework-admin', 'admin');
    }

    public function enqueue_public_assets(): void
    {
        wp_enqueue_style(
            'vondev-plugin-framework-public',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/css/public.css',
            [],
            VONDEV_PLUGIN_FRAMEWORK_VERSION
        );

        wp_enqueue_script(
            'vondev-plugin-framework-public',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/js/public.js',
            ['jquery'],
            VONDEV_PLUGIN_FRAMEWORK_VERSION,
            true
        );

        $this->localize('vondev-plugin-framework-public', 'public');
    }

    private function localize(string $handle, string $context): void
    {
        wp_localize_script(
            $handle,
            'VonDevPluginFramework',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'context' => $context,
                'nonce' => wp_create_nonce('vondev_plugin_framework'),
                'restUrl' => esc_url_raw(rest_url('vondev/v1')),
            ]
        );
    }
}
