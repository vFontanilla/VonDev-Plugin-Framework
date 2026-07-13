<?php
/**
 * Centralized WordPress hook loader.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Loader
{
    /**
     * @var array<int, array{hook:string, component:object|string, callback:string, priority:int, args:int}>
     */
    private array $actions = [];

    /**
     * @var array<int, array{hook:string, component:object|string, callback:string, priority:int, args:int}>
     */
    private array $filters = [];

    public function add_action(
        string $hook,
        object|string $component,
        string $callback,
        int $priority = 10,
        int $args = 1
    ): void {
        $this->actions[] = compact('hook', 'component', 'callback', 'priority', 'args');
    }

    public function add_filter(
        string $hook,
        object|string $component,
        string $callback,
        int $priority = 10,
        int $args = 1
    ): void {
        $this->filters[] = compact('hook', 'component', 'callback', 'priority', 'args');
    }

    public function run(): void
    {
        foreach ($this->filters as $filter) {
            add_filter(
                $filter['hook'],
                [$filter['component'], $filter['callback']],
                $filter['priority'],
                $filter['args']
            );
        }

        foreach ($this->actions as $action) {
            add_action(
                $action['hook'],
                [$action['component'], $action['callback']],
                $action['priority'],
                $action['args']
            );
        }
    }
}
