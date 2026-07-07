<?php
/**
 * Optional integration configuration.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

use VonDev\Plugin\Integrations\ACFIntegration;
use VonDev\Plugin\Integrations\ClioIntegration;
use VonDev\Plugin\Integrations\DokanIntegration;
use VonDev\Plugin\Integrations\ElementorIntegration;
use VonDev\Plugin\Integrations\GravityFormsIntegration;
use VonDev\Plugin\Integrations\PMProIntegration;
use VonDev\Plugin\Integrations\StripeIntegration;
use VonDev\Plugin\Integrations\WooCommerceIntegration;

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
