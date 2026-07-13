<?php
/**
 * AJAX connection test for Google Sheets.
 *
 * @package VonDev\AdventureBookingIntegration\Ajax
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Ajax;

use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\ConnectionTester;
use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\GoogleSheetsService;

final class GoogleSheetsConnectionAjax extends AjaxController
{
    public function handle(): void
    {
        $request = $this->request();
        $nonce = isset($request['nonce']) ? (string) $request['nonce'] : '';

        if (! is_user_logged_in()) {
            $this->error(
                __('Google Sheets test failed: you are not logged in.', 'adventure-booking-integration'),
                403
            );
        }

        if (! wp_verify_nonce($nonce, 'vondev_adventure_booking_integration')) {
            $this->error(
                __('Google Sheets test failed: security nonce is invalid or expired. Refresh the settings page and try again.', 'adventure-booking-integration'),
                403,
                [
                    'has_nonce' => '' !== $nonce,
                ]
            );
        }

        if (! current_user_can('manage_options')) {
            $this->error(
                __('Google Sheets test failed: your user cannot manage options.', 'adventure-booking-integration'),
                403,
                [
                    'user_id' => get_current_user_id(),
                ]
            );
        }

        $result = (new ConnectionTester(new GoogleSheetsService()))->test();

        $this->success($result, 200);
    }
}
