<?php
/**
 * Contract for Google Sheets payload builders.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\Contracts
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\Contracts;

interface PayloadBuilderInterface
{
    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public function build(string $event, string $source, array $data, string $secret): array;
}
