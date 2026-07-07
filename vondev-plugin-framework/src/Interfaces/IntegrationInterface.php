<?php
/**
 * Contract for optional plugin integrations.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface IntegrationInterface
{
    public function is_available(): bool;

    public function register(): void;
}
