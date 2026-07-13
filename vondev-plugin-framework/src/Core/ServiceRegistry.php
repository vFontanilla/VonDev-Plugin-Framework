<?php
/**
 * Registers bootable framework services.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

use VonDev\Plugin\Interfaces\ServiceInterface;

final class ServiceRegistry
{
    /**
     * @var ServiceInterface[]
     */
    private array $services = [];

    public function __construct(private readonly ?Container $container = null)
    {
    }

    public function add(ServiceInterface $service): void
    {
        $this->services[] = $service;
    }

    /**
     * @param array<int, class-string<ServiceInterface>|ServiceInterface> $services
     */
    public function add_many(array $services): void
    {
        foreach ($services as $service) {
            if (is_string($service) && ! class_exists($service)) {
                Logger::error('Service provider class does not exist.', ['service' => $service]);
                continue;
            }

            $instance = is_string($service) ? $this->make($service) : $service;

            if (! $instance instanceof ServiceInterface) {
                Logger::error('Invalid service provider.', ['service' => is_string($service) ? $service : get_debug_type($service)]);
                continue;
            }

            $this->add($instance);
        }
    }

    private function make(string $class): object
    {
        return $this->container ? $this->container->get($class) : new $class();
    }

    public function register_all(): void
    {
        foreach ($this->services as $service) {
            $service->register();
        }
    }
}
