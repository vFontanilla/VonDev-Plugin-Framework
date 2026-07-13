<?php
/**
 * Registers WordPress hooks from configuration.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class HookRegistrar
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private readonly array $config = [], private readonly ?Container $container = null)
    {
    }

    public function register(Loader $loader): void
    {
        foreach ((array) ($this->config['actions'] ?? []) as $hook) {
            $this->register_hook($loader, 'action', (array) $hook);
        }

        foreach ((array) ($this->config['filters'] ?? []) as $hook) {
            $this->register_hook($loader, 'filter', (array) $hook);
        }
    }

    /**
     * @param array<string, mixed> $hook
     */
    private function register_hook(Loader $loader, string $type, array $hook): void
    {
        $name = (string) ($hook['hook'] ?? '');
        $component = $hook['component'] ?? null;
        $callback = (string) ($hook['callback'] ?? '');
        $priority = (int) ($hook['priority'] ?? 10);
        $args = (int) ($hook['args'] ?? 1);

        if ('' === $name || ! is_string($component) || '' === $callback) {
            Logger::error('Invalid hook configuration.', ['type' => $type, 'hook' => $hook]);
            return;
        }

        if (! class_exists($component)) {
            Logger::error('Hook component class does not exist.', ['type' => $type, 'hook' => $name, 'component' => $component]);
            return;
        }

        $instance = $this->make($component);

        if (! method_exists($instance, $callback)) {
            Logger::error('Invalid hook callback.', ['type' => $type, 'hook' => $name, 'component' => $component, 'callback' => $callback]);
            return;
        }

        if ('filter' === $type) {
            $loader->add_filter($name, $instance, $callback, $priority, $args);
            return;
        }

        $loader->add_action($name, $instance, $callback, $priority, $args);
    }

    private function make(string $class): object
    {
        return $this->container ? $this->container->get($class) : new $class();
    }
}
