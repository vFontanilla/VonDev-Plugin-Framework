<?php
/**
 * Runs request middleware in sequence.
 *
 * @package VonDev\AdventureBookingIntegration\Middleware
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Middleware;

use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareInterface;
use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareResultInterface;

final class Pipeline
{
    /**
     * @param MiddlewareInterface[] $middleware
     */
    public function __construct(private readonly array $middleware = [])
    {
    }

    /**
     * @param array<string, mixed> $request
     */
    public function process(array $request): MiddlewareResultInterface
    {
        foreach ($this->middleware as $middleware) {
            $result = $middleware->handle($request);

            if (! $result->passed()) {
                return $result;
            }
        }

        return MiddlewareResult::pass();
    }
}
