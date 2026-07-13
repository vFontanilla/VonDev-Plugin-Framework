<?php
/**
 * Builds standard Google Sheets payloads.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations\GoogleSheets
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations\GoogleSheets;

use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\Contracts\PayloadBuilderInterface;

final class PayloadBuilder implements PayloadBuilderInterface
{
    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function build(string $event, string $source, array $data, string $secret): array
    {
        return [
            'event' => $event,
            'timestamp' => wp_date('F j, Y g:i A'),
            'timestamp_iso' => gmdate('c'),
            'source' => $source,
            'secret' => $secret,
            'data' => $data,
        ];
    }
}
