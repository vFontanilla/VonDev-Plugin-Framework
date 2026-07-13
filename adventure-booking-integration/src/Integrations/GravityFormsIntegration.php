<?php
/**
 * Gravity Forms integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

final class GravityFormsIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'gravity_forms';
    }

    public function is_available(): bool
    {
        return $this->class_exists('GFForms');
    }
}
