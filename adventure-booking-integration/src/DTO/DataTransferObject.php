<?php
/**
 * Base immutable data transfer object.
 *
 * @package VonDev\AdventureBookingIntegration\DTO
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\DTO;

abstract class DataTransferObject
{
    /**
     * @return array<string, mixed>
     */
    abstract public function to_array(): array;
}
