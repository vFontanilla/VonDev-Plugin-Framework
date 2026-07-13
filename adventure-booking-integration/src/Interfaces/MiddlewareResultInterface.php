<?php
/**
 * Contract for middleware results.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface MiddlewareResultInterface
{
    public function passed(): bool;

    public function message(): string;

    public function status(): int;
}
