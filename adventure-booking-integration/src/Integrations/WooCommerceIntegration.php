<?php
/**
 * WooCommerce integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\GoogleSheetsService;
use VonDev\AdventureBookingIntegration\Integrations\WooCommerce\WooCommerceOrderSync;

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
