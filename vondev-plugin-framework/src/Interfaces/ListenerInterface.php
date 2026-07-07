<?php
/**
 * Contract for event listeners.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

interface ListenerInterface
{
    public function handle(EventInterface $event): void;
}
