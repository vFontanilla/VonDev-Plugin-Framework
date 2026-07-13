<?php
/**
 * Sends framework payloads to Google Apps Script.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations\GoogleSheets
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations\GoogleSheets;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Integrations\GoogleSheets\Contracts\PayloadBuilderInterface;

final class GoogleSheetsService
{
    private const OPTION_NAME = 'vondev_adventure_booking_integration_options';

    public function __construct(private readonly ?PayloadBuilderInterface $payload_builder = null)
    {
    }

    public function is_configured(): bool
    {
        return '' !== $this->apps_script_url() && '' !== $this->webhook_secret();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{success:bool,message:string,status_code:int,data:array<string,mixed>}
     */
    public function send(string $event, string $source, array $data): array
    {
        if (! $this->enabled()) {
            return $this->result(false, __('Google Sheets integration is disabled.', 'adventure-booking-integration'), 400);
        }

        if (! $this->is_configured()) {
            return $this->result(false, __('Google Sheets integration is not configured.', 'adventure-booking-integration'), 400);
        }

        $payload = $this->builder()->build($event, $source, $data, $this->webhook_secret());

        Logger::info('Sending Google Sheets payload.', ['event' => $event, 'source' => $source]);

        $response = wp_remote_post(
            $this->apps_script_url(),
            [
                'timeout' => 15,
                'redirection' => 0,
                'body' => [
                    'payload' => wp_json_encode($payload),
                ],
            ]
        );

        if (is_wp_error($response)) {
            Logger::error('Google Sheets request failed.', ['message' => $response->get_error_message()]);

            return $this->result(false, $response->get_error_message(), 500);
        }

        $status_code = (int) wp_remote_retrieve_response_code($response);
        $body = (string) wp_remote_retrieve_body($response);
        $decoded = json_decode($body, true);
        $data = is_array($decoded) ? $decoded : ['raw' => $body];

        if ($status_code >= 300 && $status_code < 400) {
            Logger::info('Google Sheets payload accepted with redirect response.', ['status_code' => $status_code]);

            return $this->result(
                true,
                __('Google Sheets accepted the payload.', 'adventure-booking-integration'),
                $status_code,
                [
                    'redirect' => wp_remote_retrieve_header($response, 'location'),
                ]
            );
        }

        if ($status_code < 200 || $status_code >= 300) {
            Logger::error('Google Sheets request returned an error.', ['status_code' => $status_code, 'body' => $body]);

            return $this->result(
                false,
                sprintf(
                    /* translators: 1: HTTP status code, 2: response body excerpt. */
                    __('Google Sheets request failed with HTTP %1$d. Response: %2$s', 'adventure-booking-integration'),
                    $status_code,
                    $this->body_excerpt($body)
                ),
                $status_code,
                $data
            );
        }

        if (is_array($decoded) && array_key_exists('success', $decoded) && true !== (bool) $decoded['success']) {
            $message = isset($decoded['message'])
                ? (string) $decoded['message']
                : __('Google Apps Script reported a failure.', 'adventure-booking-integration');

            Logger::error('Google Apps Script reported a failure.', ['status_code' => $status_code, 'body' => $body]);

            return $this->result(false, $message, $status_code, $data);
        }

        Logger::info('Google Sheets payload sent successfully.', ['status_code' => $status_code]);

        $message = is_array($decoded) && isset($decoded['message'])
            ? (string) $decoded['message']
            : __('Google Sheets request succeeded.', 'adventure-booking-integration');

        return $this->result(true, $message, $status_code, $data);
    }

    public function enabled(): bool
    {
        return 1 === (int) $this->option('google_sheets_enabled', 0);
    }

    private function apps_script_url(): string
    {
        return esc_url_raw((string) $this->option('google_sheets_apps_script_url', ''));
    }

    private function webhook_secret(): string
    {
        return (string) $this->option('google_sheets_webhook_secret', '');
    }

    /**
     * @return mixed
     */
    private function option(string $key, mixed $default): mixed
    {
        $options = get_option(self::OPTION_NAME, []);

        if (! is_array($options)) {
            return $default;
        }

        return $options[$key] ?? $default;
    }

    private function builder(): PayloadBuilderInterface
    {
        return $this->payload_builder ?? new PayloadBuilder();
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array{success:bool,message:string,status_code:int,data:array<string,mixed>}
     */
    private function result(bool $success, string $message, int $status_code, array $data = []): array
    {
        return [
            'success' => $success,
            'message' => $message,
            'status_code' => $status_code,
            'data' => $data,
        ];
    }

    private function body_excerpt(string $body): string
    {
        $body = trim(wp_strip_all_tags($body));

        if ('' === $body) {
            return __('No response body.', 'adventure-booking-integration');
        }

        return substr($body, 0, 240);
    }
}
