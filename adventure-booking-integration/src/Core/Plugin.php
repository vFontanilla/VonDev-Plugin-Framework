<?php
/**
 * Main plugin coordinator.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

use VonDev\AdventureBookingIntegration\Admin\Admin;
use VonDev\AdventureBookingIntegration\Ajax\ExampleAjax;
use VonDev\AdventureBookingIntegration\Ajax\GoogleSheetsConnectionAjax;
use VonDev\AdventureBookingIntegration\Events\EventDispatcher;
use VonDev\AdventureBookingIntegration\Events\FrameworkBooted;
use VonDev\AdventureBookingIntegration\Frontend\Frontend;
use VonDev\AdventureBookingIntegration\Notifications\NotificationManager;
use VonDev\AdventureBookingIntegration\Rest\HealthController;
use VonDev\AdventureBookingIntegration\Scheduler\Scheduler;

final class Plugin
{
    private static ?self $instance = null;

    private Loader $loader;

    private Config $config;

    private EventDispatcher $events;

    private NotificationManager $notifications;

    private function __construct()
    {
        $this->loader = new Loader();
        $this->config = new Config(VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH . 'config');
        $this->events = new EventDispatcher($this->config->all('events.listeners'));
        $this->notifications = new NotificationManager(
            $this->config->all('notifications.channels'),
            (string) $this->config->get('notifications.default', 'log')
        );
        $this->register_hooks();
    }

    public static function instance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function run(): void
    {
        $this->loader->run();
        $this->events->dispatch(new FrameworkBooted(VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION));
        Logger::info('Adventure Booking Integration initialized.');
    }

    public function loader(): Loader
    {
        return $this->loader;
    }

    public function events(): EventDispatcher
    {
        return $this->events;
    }

    public function notifications(): NotificationManager
    {
        return $this->notifications;
    }

    private function register_hooks(): void
    {
        $assets = new Assets();
        $template_loader = new TemplateLoader(VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH . 'templates');
        $settings_builder = new SettingsBuilder($this->config->all('settings'));
        $scheduler = new Scheduler($this->config->all('scheduler'));
        $service_registry = new ServiceRegistry();
        $integration_manager = new IntegrationManager($this->config->all('integrations.providers'));
        $admin = new Admin($template_loader, $settings_builder);
        $frontend = new Frontend();
        $health_controller = new HealthController();
        $example_ajax = new ExampleAjax();
        $google_sheets_ajax = new GoogleSheetsConnectionAjax();

        $service_registry->add($settings_builder);
        $scheduler->register();

        $this->loader->add_action('admin_init', $service_registry, 'register_all');
        $this->loader->add_action('init', $integration_manager, 'register_available');
        $this->loader->add_action('admin_enqueue_scripts', $assets, 'enqueue_admin_assets');
        $this->loader->add_action('wp_enqueue_scripts', $assets, 'enqueue_public_assets');
        $this->loader->add_action('admin_menu', $admin, 'register_menu');
        $this->loader->add_action('wp_footer', $frontend, 'render_footer_marker');
        $this->loader->add_action('rest_api_init', $health_controller, 'register_routes');
        $this->loader->add_action('wp_ajax_vondev_adventure_booking_integration_example', $example_ajax, 'handle');
        $this->loader->add_action('wp_ajax_nopriv_vondev_adventure_booking_integration_example', $example_ajax, 'handle_public');
        $this->loader->add_action('wp_ajax_vondev_adventure_booking_integration_google_sheets_test', $google_sheets_ajax, 'handle');
    }
}
