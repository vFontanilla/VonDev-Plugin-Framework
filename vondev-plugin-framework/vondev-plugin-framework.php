<?php
/**
 * Plugin Name: Platform Integration
 * Plugin URI: https://vondev.local
 * Description: A reusable WordPress platform integration framework for automation, commerce, and external services.
 * Version: 8.0.0
 * Author: SLA
 * Text Domain: vondev-plugin-framework
 * Domain Path: /languages
 * Requires PHP: 8.2
 * Requires at least: 6.0
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

use VonDev\Plugin\Core\Activator;
use VonDev\Plugin\Core\Compatibility;
use VonDev\Plugin\Core\Deactivator;
use VonDev\Plugin\Core\Plugin;
use VonDev\Plugin\Cli\VonDevCommand;

if (! defined('ABSPATH')) {
    exit;
}

define('VONDEV_PLUGIN_FRAMEWORK_VERSION', '8.0.0');
define('VONDEV_PLUGIN_FRAMEWORK_FILE', __FILE__);
define('VONDEV_PLUGIN_FRAMEWORK_PATH', plugin_dir_path(__FILE__));
define('VONDEV_PLUGIN_FRAMEWORK_URL', plugin_dir_url(__FILE__));
define('VONDEV_PLUGIN_FRAMEWORK_BASENAME', plugin_basename(__FILE__));
define('VONDEV_PLUGIN_FRAMEWORK_TEXT_DOMAIN', 'vondev-plugin-framework');

$vondev_autoload = VONDEV_PLUGIN_FRAMEWORK_PATH . 'vendor/autoload.php';

if (file_exists($vondev_autoload)) {
    require_once $vondev_autoload;
} else {
    spl_autoload_register(
        static function (string $class): void {
            $prefix = 'VonDev\\Plugin\\';

            if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
                return;
            }

            $relative_class = substr($class, strlen($prefix));
            $file = VONDEV_PLUGIN_FRAMEWORK_PATH . 'src/' . str_replace('\\', '/', $relative_class) . '.php';

            if (file_exists($file)) {
                require_once $file;
            }
        }
    );
}

register_activation_hook(__FILE__, [Activator::class, 'activate']);
register_deactivation_hook(__FILE__, [Deactivator::class, 'deactivate']);

add_action(
    'plugins_loaded',
    static function (): void {
        if (! Compatibility::passes()) {
            add_action('admin_notices', [Compatibility::class, 'admin_notice']);

            return;
        }

        Plugin::instance()->run();
    }
);

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('vondev', VonDevCommand::class);
    WP_CLI::add_command('vondev make:service', static function (array $args): void {
        (new VonDevCommand())->make_service($args);
    });
    WP_CLI::add_command('vondev make:plugin', static function (array $args, array $assoc_args = []): void {
        (new VonDevCommand())->make_plugin($args, $assoc_args);
    });
    WP_CLI::add_command('vondev make:repository', static function (array $args): void {
        (new VonDevCommand())->make_repository($args);
    });
    WP_CLI::add_command('vondev make:validator', static function (array $args): void {
        (new VonDevCommand())->make_validator($args);
    });
    WP_CLI::add_command('vondev make:event', static function (array $args): void {
        (new VonDevCommand())->make_event($args);
    });
    WP_CLI::add_command('vondev make:listener', static function (array $args): void {
        (new VonDevCommand())->make_listener($args);
    });
    WP_CLI::add_command('vondev make:middleware', static function (array $args): void {
        (new VonDevCommand())->make_middleware($args);
    });
    WP_CLI::add_command('vondev make:rest', static function (array $args): void {
        (new VonDevCommand())->make_rest($args);
    });
    WP_CLI::add_command('vondev make:ajax', static function (array $args): void {
        (new VonDevCommand())->make_ajax($args);
    });
    WP_CLI::add_command('vondev make:integration', static function (array $args): void {
        (new VonDevCommand())->make_integration($args);
    });
    WP_CLI::add_command('vondev make:shortcode', static function (array $args): void {
        (new VonDevCommand())->make_shortcode($args);
    });
    WP_CLI::add_command('vondev make:cpt', static function (array $args): void {
        (new VonDevCommand())->make_cpt($args);
    });
    WP_CLI::add_command('vondev make:taxonomy', static function (array $args): void {
        (new VonDevCommand())->make_taxonomy($args);
    });
    WP_CLI::add_command('vondev make:widget', static function (array $args): void {
        (new VonDevCommand())->make_widget($args);
    });
}
