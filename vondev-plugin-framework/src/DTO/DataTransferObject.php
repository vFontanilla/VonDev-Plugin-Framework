<?php
/**
 * Base immutable data transfer object.
 *
 * @package VonDev\Plugin\DTO
 */

declare(strict_types=1);

namespace VonDev\Plugin\DTO;

abstract class DataTransferObject
{
    /**
     * @return array<string, mixed>
     */
    abstract public function to_array(): array;
}
