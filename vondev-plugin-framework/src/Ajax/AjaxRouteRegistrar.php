<?php
/**
 * Registers AJAX handlers from configuration.
 *
 * @package VonDev\Plugin\Ajax
 */

declare(strict_types=1);

namespace VonDev\Plugin\Ajax;

use VonDev\Plugin\Core\Container;
use VonDev\Plugin\Core\Loader;
use VonDev\Plugin\Core\Logger;

final class AjaxRouteRegistrar
{
    /**
     * @param array<int, array<string, mixed>> $routes
     */
    public function __construct(private readonly array $routes = [], private readonly ?Container $container = null)
    {
    }

    public function register(Loader $loader): void
    {
        foreach ($this->routes as $route) {
            $action = (string) ($route['action'] ?? '');
            $controller = $route['controller'] ?? null;
            $method = (string) ($route['method'] ?? 'handle');
            $authenticated = (bool) ($route['authenticated'] ?? true);
            $public = (bool) ($route['public'] ?? false);

            if ('' === $action || ! is_string($controller)) {
                Logger::error('Invalid AJAX route configuration.', ['route' => $route]);
                continue;
            }

            if (! class_exists($controller)) {
                Logger::error('AJAX controller class does not exist.', ['action' => $action, 'controller' => $controller]);
                continue;
            }

            $instance = $this->make($controller);

            if (! method_exists($instance, $method)) {
                Logger::error('Invalid AJAX route handler.', ['action' => $action, 'controller' => $controller, 'method' => $method]);
                continue;
            }

            if ($authenticated) {
                $loader->add_action('wp_ajax_' . $action, $instance, $method);
            }

            if ($public) {
                $loader->add_action('wp_ajax_nopriv_' . $action, $instance, $method);
            }
        }
    }

    private function make(string $class): object
    {
        return $this->container ? $this->container->get($class) : new $class();
    }
}
