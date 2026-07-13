<?php
/**
 * Advanced Custom Fields integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

final class ACFIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'acf';
    }

    public function is_available(): bool
    {
        return $this->function_exists('acf') || $this->class_exists('ACF');
    }
}
