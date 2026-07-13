<?php
/**
 * Registers bootable framework services.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

use VonDev\AdventureBookingIntegration\Interfaces\ServiceInterface;

final class ServiceRegistry
{
    /**
     * @var ServiceInterface[]
     */
    private array $services = [];

    public function add(ServiceInterface $service): void
    {
        $this->services[] = $service;
    }

    public function register_all(): void
    {
        foreach ($this->services as $service) {
            $service->register();
        }
    }
}
