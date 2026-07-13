<?php
/**
 * Plugin Name: Adventure Booking Integration
 * Plugin URI: https://vondev.local
 * Description: A reusable WordPress platform integration framework for automation, commerce, and external services.
 * Version: 8.0.0
 * Author: SLA
 * Text Domain: adventure-booking-integration
 * Domain Path: /languages
 * Requires PHP: 8.2
 * Requires at least: 6.0
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

use VonDev\AdventureBookingIntegration\Core\Activator;
use VonDev\AdventureBookingIntegration\Core\Compatibility;
use VonDev\AdventureBookingIntegration\Core\Deactivator;
use VonDev\AdventureBookingIntegration\Core\Plugin;
use VonDev\AdventureBookingIntegration\Cli\VonDevCommand;

if (! defined('ABSPATH')) {
    exit;
}

define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION', '8.0.0');
define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_FILE', __FILE__);
define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH', plugin_dir_path(__FILE__));
define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_URL', plugin_dir_url(__FILE__));
define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_BASENAME', plugin_basename(__FILE__));
define('VONDEV_ADVENTURE_BOOKING_INTEGRATION_TEXT_DOMAIN', 'adventure-booking-integration');

$vondev_autoload = VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH . 'vendor/autoload.php';

if (file_exists($vondev_autoload)) {
    require_once $vondev_autoload;
} else {
    spl_autoload_register(
        static function (string $class): void {
            $prefix = 'VonDev\\AdventureBookingIntegration\\';

            if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
                return;
            }

            $relative_class = substr($class, strlen($prefix));
            $file = VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH . 'src/' . str_replace('\\', '/', $relative_class) . '.php';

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
    WP_CLI::add_command('adventure-booking-integration', VonDevCommand::class);
    WP_CLI::add_command('adventure-booking-integration make:service', static function (array $args): void {
        (new VonDevCommand())->make_service($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:plugin', static function (array $args): void {
        (new VonDevCommand())->make_plugin($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:repository', static function (array $args): void {
        (new VonDevCommand())->make_repository($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:validator', static function (array $args): void {
        (new VonDevCommand())->make_validator($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:event', static function (array $args): void {
        (new VonDevCommand())->make_event($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:listener', static function (array $args): void {
        (new VonDevCommand())->make_listener($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:middleware', static function (array $args): void {
        (new VonDevCommand())->make_middleware($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:rest', static function (array $args): void {
        (new VonDevCommand())->make_rest($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:ajax', static function (array $args): void {
        (new VonDevCommand())->make_ajax($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:integration', static function (array $args): void {
        (new VonDevCommand())->make_integration($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:shortcode', static function (array $args): void {
        (new VonDevCommand())->make_shortcode($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:cpt', static function (array $args): void {
        (new VonDevCommand())->make_cpt($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:taxonomy', static function (array $args): void {
        (new VonDevCommand())->make_taxonomy($args);
    });
    WP_CLI::add_command('adventure-booking-integration make:widget', static function (array $args): void {
        (new VonDevCommand())->make_widget($args);
    });
}
