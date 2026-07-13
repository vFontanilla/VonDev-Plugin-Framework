<?php
/**
 * Middleware result value object.
 *
 * @package VonDev\AdventureBookingIntegration\Middleware
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Middleware;

use VonDev\AdventureBookingIntegration\Interfaces\MiddlewareResultInterface;

final class MiddlewareResult implements MiddlewareResultInterface
{
    public function __construct(
        private readonly bool $passed,
        private readonly string $message = '',
        private readonly int $status = 403
    ) {
    }

    public static function pass(): self
    {
        return new self(true);
    }

    public static function fail(string $message, int $status = 403): self
    {
        return new self(false, $message, $status);
    }

    public function passed(): bool
    {
        return $this->passed;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function status(): int
    {
        return $this->status;
    }
}
