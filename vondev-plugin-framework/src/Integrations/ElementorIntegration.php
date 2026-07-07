<?php
/**
 * Elementor integration adapter.
 *
 * @package VonDev\Plugin\Integrations
 */

declare(strict_types=1);

namespace VonDev\Plugin\Integrations;

final class ElementorIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'elementor';
    }

    public function is_available(): bool
    {
        return $this->constant_defined('ELEMENTOR_VERSION') || did_action('elementor/loaded') > 0;
    }
}
