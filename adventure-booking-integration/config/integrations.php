<?php
/**
 * Optional integration configuration.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

use VonDev\AdventureBookingIntegration\Integrations\ACFIntegration;
use VonDev\AdventureBookingIntegration\Integrations\ClioIntegration;
use VonDev\AdventureBookingIntegration\Integrations\DokanIntegration;
use VonDev\AdventureBookingIntegration\Integrations\ElementorIntegration;
use VonDev\AdventureBookingIntegration\Integrations\GravityFormsIntegration;
use VonDev\AdventureBookingIntegration\Integrations\PMProIntegration;
use VonDev\AdventureBookingIntegration\Integrations\StripeIntegration;
use VonDev\AdventureBookingIntegration\Integrations\WooCommerceIntegration;

return [
    'providers' => [
        WooCommerceIntegration::class,
        ElementorIntegration::class,
        PMProIntegration::class,
        ACFIntegration::class,
        GravityFormsIntegration::class,
        DokanIntegration::class,
        StripeIntegration::class,
        ClioIntegration::class,
    ],
];
