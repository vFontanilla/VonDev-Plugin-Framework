<?php
/**
 * Sends WooCommerce order data to Google Sheets.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations\WooCommerce
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations\WooCommerce;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\GoogleSheetsService;

final class WooCommerceOrderSync
{
    private const OPTION_NAME = 'vondev_adventure_booking_integration_options';

    /**
     * @var array<int, int>
     */
    private const DEFAULT_TRACKED_PRODUCT_IDS = [
        272356,
        272345,
        272358,
        272360,
        272361,
        272364,
        272362,
        272363,
        273327,
    ];

    public function __construct(private readonly GoogleSheetsService $google_sheets)
    {
    }

    public function register(): void
    {
        add_action('woocommerce_new_order', [$this, 'sync_order'], 10, 1);
        add_action('woocommerce_order_status_changed', [$this, 'sync_order_status_change'], 10, 4);
    }

    public function sync_order(int $order_id): void
    {
        $this->sync_order_event($order_id, 'order.created');
    }

    public function sync_order_status_change(int $order_id, string $old_status, string $new_status, mixed $order = null): void
    {
        if ($old_status === $new_status) {
            return;
        }

        $this->sync_order_event(
            $order_id,
            'order.status_changed',
            [
                'message' => sprintf('Order status changed from %s to %s.', $old_status, $new_status),
                'previous_status' => $old_status,
                'new_status' => $new_status,
            ],
            $order
        );
    }

    /**
     * @param array<string, mixed> $extra
     */
    private function sync_order_event(int $order_id, string $event, array $extra = [], mixed $order = null): void
    {
        if (! function_exists('wc_get_order')) {
            return;
        }

        if (! is_object($order) || ! method_exists($order, 'get_id')) {
            $order = wc_get_order($order_id);
        }

        if (! $order) {
            Logger::warning('WooCommerce order sync skipped because order was not found.', ['order_id' => $order_id]);
            return;
        }

        $products = $this->tracked_products($order);

        if ([] === $products) {
            Logger::info('WooCommerce order sync skipped because no tracked products were found.', ['order_id' => $order_id]);
            return;
        }

        $result = $this->google_sheets->send(
            $event,
            'woocommerce',
            array_merge($this->build_order_payload($order, $products), $extra)
        );

        if (! $result['success']) {
            Logger::error('WooCommerce order sync to Google Sheets failed.', ['order_id' => $order_id, 'result' => $result]);
        }
    }

    /**
     * @param array<int, array{product_id:int,name:string,quantity:int}> $products
     *
     * @return array<string, mixed>
     */
    private function build_order_payload(mixed $order, array $products): array
    {
        $created_at = $order->get_date_created();

        return [
            'order_id' => $order->get_id(),
            'product_name' => implode('; ', array_column($products, 'name')),
            'quantity' => implode('; ', array_map(static fn (array $product): string => (string) $product['quantity'], $products)),
            'product_ids' => implode('; ', array_map(static fn (array $product): string => (string) $product['product_id'], $products)),
            'products' => $products,
            'customer' => trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name()),
            'email' => $order->get_billing_email(),
            'total' => $order->get_total(),
            'currency' => $order->get_currency(),
            'status' => $order->get_status(),
            'created_at' => $created_at ? wp_date('F j, Y g:i A', $created_at->getTimestamp()) : '',
            'created_at_iso' => $created_at ? $created_at->date('c') : '',
        ];
    }

    /**
     * @return array<int, array{product_id:int,name:string,quantity:int}>
     */
    private function tracked_products(mixed $order): array
    {
        $products = [];

        foreach ($order->get_items('line_item') as $item) {
            if (! is_object($item) || ! method_exists($item, 'get_product_id')) {
                continue;
            }

            $product_id = (int) $item->get_product_id();
            $variation_id = method_exists($item, 'get_variation_id') ? (int) $item->get_variation_id() : 0;
            $matched_product_id = $this->tracked_product_id($product_id, $variation_id);

            if (0 === $matched_product_id) {
                continue;
            }

            $products[] = [
                'product_id' => $matched_product_id,
                'name' => method_exists($item, 'get_name') ? (string) $item->get_name() : '',
                'quantity' => method_exists($item, 'get_quantity') ? (int) $item->get_quantity() : 0,
            ];
        }

        return $products;
    }

    private function tracked_product_id(int $product_id, int $variation_id): int
    {
        $tracked_product_ids = $this->tracked_product_ids();

        if (in_array($variation_id, $tracked_product_ids, true)) {
            return $variation_id;
        }

        if (in_array($product_id, $tracked_product_ids, true)) {
            return $product_id;
        }

        return 0;
    }

    /**
     * @return array<int, int>
     */
    private function tracked_product_ids(): array
    {
        $options = get_option(self::OPTION_NAME, []);
        $raw_ids = is_array($options)
            ? (string) ($options['google_sheets_tracked_product_ids'] ?? '')
            : '';

        if ('' === trim($raw_ids)) {
            return self::DEFAULT_TRACKED_PRODUCT_IDS;
        }

        $ids = preg_split('/[\s,]+/', $raw_ids) ?: [];

        return array_values(
            array_unique(
                array_filter(
                    array_map('absint', $ids)
                )
            )
        );
    }
}
