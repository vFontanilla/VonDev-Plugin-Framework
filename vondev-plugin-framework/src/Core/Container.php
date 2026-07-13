<?php
/**
 * Lightweight service container.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class Container
{
    /**
     * @var array<class-string, object>
     */
    private array $instances = [];

    public function set(string $id, object $instance): void
    {
        $this->instances[$id] = $instance;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    public function get(string $id): object
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (! class_exists($id)) {
            throw new \InvalidArgumentException('Container class does not exist: ' . $id);
        }

        $reflection = new \ReflectionClass($id);
        $constructor = $reflection->getConstructor();

        if (null === $constructor || 0 === $constructor->getNumberOfParameters()) {
            /** @var T $instance */
            $instance = new $id();
            $this->instances[$id] = $instance;

            return $instance;
        }

        $arguments = [];

        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();

            if ($type instanceof \ReflectionNamedType && ! $type->isBuiltin()) {
                $arguments[] = $this->get($type->getName());
                continue;
            }

            if ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
                continue;
            }

            throw new \RuntimeException(sprintf('Cannot resolve parameter $%s for %s.', $parameter->getName(), $id));
        }

        /** @var T $instance */
        $instance = $reflection->newInstanceArgs($arguments);
        $this->instances[$id] = $instance;

        return $instance;
    }
}
