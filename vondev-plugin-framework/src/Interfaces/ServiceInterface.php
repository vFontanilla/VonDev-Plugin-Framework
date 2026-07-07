<?php
/**
 * Contract for bootable services.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface ServiceInterface
{
    public function register(): void;
}
