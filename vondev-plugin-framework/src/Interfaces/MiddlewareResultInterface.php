<?php
/**
 * Contract for middleware results.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface MiddlewareResultInterface
{
    public function passed(): bool;

    public function message(): string;

    public function status(): int;
}
