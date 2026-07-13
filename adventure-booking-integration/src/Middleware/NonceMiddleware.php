<?php
/**
 * Validates a WordPress nonce from request data.
 *
 * @package VonDev\AdventureBookingIntegration\Middleware
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Middleware;

use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareInterface;
use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareResultInterface;

final class NonceMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly string $action,
        private readonly string $field = 'nonce'
    ) {
    }

    /**
     * @param array<string, mixed> $request
     */
    public function handle(array $request): MiddlewareResultInterface
    {
        $nonce = isset($request[$this->field]) ? (string) $request[$this->field] : '';

        if (wp_verify_nonce($nonce, $this->action)) {
            return MiddlewareResult::pass();
        }

        return MiddlewareResult::fail(__('Security check failed.', 'adventure-booking-integration'), 400);
    }
}
