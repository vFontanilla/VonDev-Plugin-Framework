<?php
/**
 * Registers REST controllers from configuration.
 *
 * @package VonDev\Plugin\Rest
 */

declare(strict_types=1);

namespace VonDev\Plugin\Rest;

use VonDev\Plugin\Core\Container;
use VonDev\Plugin\Core\Logger;

final class RestRouteRegistrar
{
    /**
     * @param array<int, class-string|object> $controllers
     */
    public function __construct(private readonly array $controllers = [], private readonly ?Container $container = null)
    {
    }

    public function register_all(): void
    {
        foreach ($this->controllers as $controller) {
            if (is_string($controller) && ! class_exists($controller)) {
                Logger::error('REST controller class does not exist.', ['controller' => $controller]);
                continue;
            }

            $instance = is_string($controller) ? $this->make($controller) : $controller;

            if (! is_object($instance) || ! method_exists($instance, 'register_routes')) {
                Logger::error(
                    'Invalid REST controller.',
                    ['controller' => is_string($controller) ? $controller : get_debug_type($controller)]
                );
                continue;
            }

            $instance->register_routes();
        }
    }

    private function make(string $class): object
    {
        return $this->container ? $this->container->get($class) : new $class();
    }
}
