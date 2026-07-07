<?php
/**
 * Contract for request middleware.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface MiddlewareInterface
{
    /**
     * @param array<string, mixed> $request
     */
    public function handle(array $request): MiddlewareResultInterface;
}
