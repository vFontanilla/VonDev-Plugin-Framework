<?php
/**
 * Configuration repository.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Config
{
    /**
     * @var array<string, mixed>
     */
    private array $items = [];

    public function __construct(private readonly string $path)
    {
    }

    /**
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $root = array_shift($segments);

        if (null === $root) {
            return $default;
        }

        $value = $this->load($root);

        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(string $key): array
    {
        $config = $this->get($key, []);

        return is_array($config) ? $config : [];
    }

    /**
     * @return mixed
     */
    private function load(string $name): mixed
    {
        if (array_key_exists($name, $this->items)) {
            return $this->items[$name];
        }

        $file = trailingslashit($this->path) . $name . '.php';

        if (! file_exists($file)) {
            $this->items[$name] = [];

            return [];
        }

        $this->items[$name] = require $file;

        return $this->items[$name];
    }
}
