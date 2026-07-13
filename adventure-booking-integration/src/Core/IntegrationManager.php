<?php
/**
 * Registers optional integrations when available.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

use VonDev\AdventureBookingIntegration\Interfaces\IntegrationInterface;

final class IntegrationManager
{
    /**
     * @param array<int, class-string<IntegrationInterface>|IntegrationInterface> $providers
     */
    public function __construct(private readonly array $providers = [])
    {
    }

    public function register_available(): void
    {
        foreach ($this->providers as $provider) {
            $integration = is_string($provider) ? new $provider() : $provider;

            if (! $integration instanceof IntegrationInterface) {
                Logger::error('Invalid integration provider.', ['provider' => is_string($provider) ? $provider : get_class($provider)]);
                continue;
            }

            if (! $integration->is_available()) {
                continue;
            }

            $integration->register();
        }
    }
}
