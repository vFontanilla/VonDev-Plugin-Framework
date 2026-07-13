<?php
/**
 * Checks a WordPress capability.
 *
 * @package VonDev\AdventureBookingIntegration\Middleware
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Middleware;

use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareInterface;
use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareResultInterface;

final class CapabilityMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly string $capability)
    {
    }

    /**
     * @param array<string, mixed> $request
     */
    public function handle(array $request): MiddlewareResultInterface
    {
        if (current_user_can($this->capability)) {
            return MiddlewareResult::pass();
        }

        return MiddlewareResult::fail(__('You do not have permission to perform this action.', 'adventure-booking-integration'));
    }
}
