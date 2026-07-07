<?php
/**
 * Plugin deactivation tasks.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class Deactivator
{
    public static function deactivate(): void
    {
        wp_clear_scheduled_hook('vondev_plugin_framework_cleanup');
        flush_rewrite_rules();
    }
}
