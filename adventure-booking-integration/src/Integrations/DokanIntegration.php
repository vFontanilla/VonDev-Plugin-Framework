<?php
/**
 * Dokan integration adapter.
 *
 * @package VonDev\AdventureBookingIntegration\Integrations
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Integrations;

final class DokanIntegration extends AbstractIntegration
{
    public function name(): string
    {
        return 'dokan';
    }

    public function is_available(): bool
    {
        return $this->function_exists('dokan') || $this->class_exists('WeDevs_Dokan');
    }
}
