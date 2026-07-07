<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

if (! defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('vondev_plugin_framework_version');
