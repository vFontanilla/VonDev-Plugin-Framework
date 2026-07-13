<?php
/**
 * Stripe integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

final class StripeIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'stripe';
    }

    public function is_available(): bool
    {
        return $this->class_exists('Stripe\\Stripe') || $this->constant_defined('STRIPE_VERSION');
    }
}
