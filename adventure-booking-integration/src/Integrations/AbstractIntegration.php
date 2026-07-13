<?php
/**
 * Base optional integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Interfaces\IntegrationInterface;

abstract class AbstractIntegration implements IntegrationInterface
{
    abstract public function name(): string;

    public function register(): void
    {
        Logger::info('Integration registered.', ['integration' => $this->name()]);

        do_action('vondev_adventure_booking_integration_integration_registered', $this->name(), $this);
    }

    protected function class_exists(string $class): bool
    {
        return class_exists($class);
    }

    protected function function_exists(string $function): bool
    {
        return function_exists($function);
    }

    protected function constant_defined(string $constant): bool
    {
        return defined($constant);
    }
}
