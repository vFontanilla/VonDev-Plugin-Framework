<?php
/**
 * Main plugin coordinator.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

use VonDev\Plugin\Admin\Admin;
use VonDev\Plugin\Ajax\AjaxRouteRegistrar;
use VonDev\Plugin\Events\EventDispatcher;
use VonDev\Plugin\Events\FrameworkBooted;
use VonDev\Plugin\Frontend\Frontend;
use VonDev\Plugin\Notifications\NotificationManager;
use VonDev\Plugin\Rest\RestRouteRegistrar;
use VonDev\Plugin\Scheduler\Scheduler;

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
        $this->config = new Config(VONDEV_PLUGIN_FRAMEWORK_PATH . 'config');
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
        $this->events->dispatch(new FrameworkBooted(VONDEV_PLUGIN_FRAMEWORK_VERSION));
        Logger::info('Platform Integration initialized.');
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
        $container = new Container();
        $assets = new Assets($this->config->all('assets'));
        $template_loader = new TemplateLoader(VONDEV_PLUGIN_FRAMEWORK_PATH . 'templates');
        $settings_builder = new SettingsBuilder($this->config->all('settings'));
        $scheduler = new Scheduler($this->config->all('scheduler'));
        $service_registry = new ServiceRegistry($container);
        $integration_manager = new IntegrationManager($this->config->all('integrations.providers'));
        $hook_registrar = new HookRegistrar($this->config->all('hooks'), $container);
        $rest_routes = new RestRouteRegistrar($this->config->all('routes.rest.controllers'), $container);
        $ajax_routes = new AjaxRouteRegistrar($this->config->all('routes.ajax.actions'), $container);
        $admin = new Admin($template_loader, $settings_builder, $this->config->all('admin.pages'));
        $frontend = new Frontend();

        $container->set(Assets::class, $assets);
        $container->set(TemplateLoader::class, $template_loader);
        $container->set(SettingsBuilder::class, $settings_builder);
        $container->set(Scheduler::class, $scheduler);

        $service_registry->add($settings_builder);
        $service_registry->add_many($this->config->all('services.shared'));
        $scheduler->register();
        $hook_registrar->register($this->loader);
        $ajax_routes->register($this->loader);

        $this->loader->add_action('admin_init', $service_registry, 'register_all');
        $this->loader->add_action('init', $integration_manager, 'register_available');
        $this->loader->add_action('admin_enqueue_scripts', $assets, 'enqueue_admin_assets');
        $this->loader->add_action('wp_enqueue_scripts', $assets, 'enqueue_public_assets');
        $this->loader->add_action('admin_menu', $admin, 'register_menu');
        $this->loader->add_action('wp_footer', $frontend, 'render_footer_marker');
        $this->loader->add_action('rest_api_init', $rest_routes, 'register_all');
    }
}
