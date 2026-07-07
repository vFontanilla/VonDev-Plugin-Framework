<?php
/**
 * Contract for framework events.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface EventInterface
{
    public function name(): string;
}
