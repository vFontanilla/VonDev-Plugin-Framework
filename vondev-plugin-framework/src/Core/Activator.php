<?php
/**
 * Plugin activation tasks.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class Activator
{
    public static function activate(): void
    {
        if (! Compatibility::passes()) {
            if (! function_exists('deactivate_plugins')) {
                require_once ABSPATH . 'wp-admin/includes/plugin.php';
            }

            deactivate_plugins(VONDEV_PLUGIN_FRAMEWORK_BASENAME);
            wp_die(esc_html(Compatibility::message()));
        }

        update_option('vondev_plugin_framework_version', VONDEV_PLUGIN_FRAMEWORK_VERSION);
        update_option('vondev_plugin_framework_activated_at', time());
        flush_rewrite_rules();
    }
}
