<?php
/**
 * WooCommerce integration adapter.
 *
 * @package VonDev\Plugin\Integrations
 */

declare(strict_types=1);

namespace VonDev\Plugin\Integrations;

use VonDev\Plugin\Integrations\GoogleSheets\GoogleSheetsService;
use VonDev\Plugin\Integrations\WooCommerce\WooCommerceOrderSync;

final class WooCommerceIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'woocommerce';
    }

    public function is_available(): bool
    {
        return $this->class_exists('WooCommerce') || $this->function_exists('WC');
    }

    public function register(): void
    {
        parent::register();

        (new WooCommerceOrderSync(new GoogleSheetsService()))->register();
    }
}
