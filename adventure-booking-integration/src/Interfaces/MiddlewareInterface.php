<?php
/**
 * Contract for request middleware.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

interface MiddlewareInterface
{
    /**
     * @param array<string, mixed> $request
     */
    public function handle(array $request): MiddlewareResultInterface;
}
