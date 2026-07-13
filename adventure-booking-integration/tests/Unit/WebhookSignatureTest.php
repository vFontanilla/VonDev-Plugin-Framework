<?php
/**
 * Webhook signature tests.
 *
 * @package VonDev\AdventureBookingIntegration\Tests\Unit
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Tests\Unit;

use PHPUnit\Framework\TestCase;
use VonDev\AdventureBookingIntegration\Services\Webhooks\WebhookSignature;

final class WebhookSignatureTest extends TestCase
{
    public function test_it_verifies_matching_signatures(): void
    {
        $signer = new WebhookSignature();
        $payload = '{"event":"created"}';
        $secret = 'test-secret';
        $signature = $signer->create($payload, $secret);

        self::assertTrue($signer->verify($payload, $signature, $secret));
    }

    public function test_it_rejects_invalid_signatures(): void
    {
        $signer = new WebhookSignature();

        self::assertFalse($signer->verify('payload', 'invalid', 'test-secret'));
    }
}
