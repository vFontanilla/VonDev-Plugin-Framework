<?php
/**
 * Paid Memberships Pro integration adapter.
 *
 * @package VonDev\Plugin\Integrations
 */

declare(strict_types=1);

namespace VonDev\Plugin\Integrations;

final class PMProIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'pmpro';
    }

    public function is_available(): bool
    {
        return $this->function_exists('pmpro_hasMembershipLevel') || $this->constant_defined('PMPRO_VERSION');
    }
}
