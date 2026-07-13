<?php
/**
 * Webhook signature verification helper.
 *
 * @package VonDev\AdventureBookingIntegration\Services\Webhooks
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Services\Webhooks;

final class WebhookSignature
{
    public function create(string $payload, string $secret): string
    {
        return hash_hmac('sha256', $payload, $secret);
    }

    public function verify(string $payload, string $signature, string $secret): bool
    {
        if ('' === $secret || '' === $signature) {
            return false;
        }

        return hash_equals($this->create($payload, $secret), $signature);
    }
}
