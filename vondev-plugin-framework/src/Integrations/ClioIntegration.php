<?php
/**
 * Clio integration adapter placeholder.
 *
 * @package VonDev\Plugin\Integrations
 */

declare(strict_types=1);

namespace VonDev\Plugin\Integrations;

final class ClioIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'clio';
    }

    public function is_available(): bool
    {
        return (bool) apply_filters('vondev_plugin_framework_clio_available', false);
    }
}
