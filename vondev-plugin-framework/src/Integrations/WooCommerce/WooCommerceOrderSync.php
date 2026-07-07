<?php
/**
 * Sends WooCommerce order data to Google Sheets.
 *
 * @package VonDev\Plugin\Integrations\WooCommerce
 */

declare(strict_types=1);

namespace VonDev\Plugin\Integrations\WooCommerce;

use VonDev\Plugin\Core\Logger;
use VonDev\Plugin\Integrations\GoogleSheets\GoogleSheetsService;

final class WooCommerceOrderSync
{
    public function __construct(private readonly GoogleSheetsService $google_sheets)
    {
    }

    public function register(): void
    {
        add_action('woocommerce_new_order', [$this, 'sync_order'], 10, 1);
    }

    public function sync_order(int $order_id): void
    {
        if (! function_exists('wc_get_order')) {
            return;
        }

        $order = wc_get_order($order_id);

        if (! $order) {
            Logger::warning('WooCommerce order sync skipped because order was not found.', ['order_id' => $order_id]);
            return;
        }

        $created_at = $order->get_date_created();

        $result = $this->google_sheets->send(
            'order.created',
            'woocommerce',
            [
                'order_id' => $order->get_id(),
                'customer' => trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()),
                'email' => $order->get_billing_email(),
                'total' => $order->get_total(),
                'currency' => $order->get_currency(),
                'status' => $order->get_status(),
                'created_at' => $created_at ? wp_date('F j, Y g:i A', $created_at->getTimestamp()) : '',
                'created_at_iso' => $created_at ? $created_at->date('c') : '',
            ]
        );

        if (! $result['success']) {
            Logger::error('WooCommerce order sync to Google Sheets failed.', ['order_id' => $order_id, 'result' => $result]);
        }
    }
}
