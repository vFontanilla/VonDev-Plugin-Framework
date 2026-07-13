<?php
/**
 * Options for generated plugin copies.
 *
 * @package VonDev\Plugin\Cli\Generators
 */

declare(strict_types=1);

namespace VonDev\Plugin\Cli\Generators;

final class PluginGenerationOptions
{
    public function __construct(public readonly bool $production = false)
    {
    }
}
