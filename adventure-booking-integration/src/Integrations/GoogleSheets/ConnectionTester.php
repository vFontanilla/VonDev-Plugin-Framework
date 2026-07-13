<?php
/**
 * Tests Google Sheets connectivity.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations\GoogleSheets
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations\GoogleSheets;

final class ConnectionTester
{
    public function __construct(private readonly GoogleSheetsService $service)
    {
    }

    /**
     * @return array{success:bool,message:string,status_code:int,data:array<string,mixed>}
     */
    public function test(): array
    {
        return $this->service->send(
            'connection.test',
            'adventure-booking-integration',
            [
                'message' => 'Google Sheets connection test',
                'test_mode' => true,
            ]
        );
    }
}
