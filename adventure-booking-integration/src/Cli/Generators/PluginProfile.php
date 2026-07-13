<?php
/**
 * Derived names for generated plugins.
 *
 * @package VonDev\AdventureBookingIntegration\Cli\Generators
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Cli\Generators;

final class PluginProfile
{
    public readonly string $name;

    public readonly string $slug;

    public readonly string $namespace;

    public readonly string $constant_prefix;

    public readonly string $function_prefix;

    public readonly string $js_object;

    public readonly string $composer_name;

    public readonly string $rest_namespace;

    public function __construct(string $name)
    {
        $this->name = trim($name);

        if ('' === $this->name) {
            throw new \InvalidArgumentException('Plugin name cannot be empty.');
        }

        $this->slug = $this->slug($this->name);
        $studly = $this->studly($this->name);

        $this->namespace = 'VonDev\\' . $studly;
        $this->constant_prefix = 'VONDEV_' . strtoupper($this->snake($this->name));
        $this->function_prefix = 'vondev_' . $this->snake($this->name);
        $this->js_object = 'VonDev' . $studly;
        $this->composer_name = 'vondev/' . $this->slug;
        $this->rest_namespace = $this->slug . '/v1';
    }

    private function slug(string $value): string
    {
        $slug = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $value));
        $slug = trim($slug, '-');

        return '' === $slug ? 'vondev-plugin' : $slug;
    }

    private function snake(string $value): string
    {
        $snake = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '_', $value));
        $snake = trim($snake, '_');

        return '' === $snake ? 'plugin' : $snake;
    }

    private function studly(string $value): string
    {
        $parts = preg_split('/[^A-Za-z0-9]+/', $value) ?: [];
        $studly = implode('', array_map(static fn (string $part): string => ucfirst(strtolower($part)), array_filter($parts)));

        return '' === $studly ? 'Plugin' : $studly;
    }
}
