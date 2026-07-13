<?php
/**
 * WP-Cron scheduler wrapper.
 *
 * @package VonDev\AdventureBookingIntegration\Scheduler
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Scheduler;

use VonDev\AdventureBookingIntegration\Interfaces\ServiceInterface;

final class Scheduler implements ServiceInterface
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private readonly array $config = [])
    {
    }

    public function register(): void
    {
        add_filter('cron_schedules', [$this, 'register_schedules']);
        add_action('init', [$this, 'register_jobs']);
    }

    /**
     * @param array<string, array<string, mixed>> $schedules
     *
     * @return array<string, array<string, mixed>>
     */
    public function register_schedules(array $schedules): array
    {
        foreach ((array) ($this->config['schedules'] ?? []) as $name => $schedule) {
            $schedules[(string) $name] = [
                'interval' => absint($schedule['interval'] ?? HOUR_IN_SECONDS),
                'display' => (string) ($schedule['display'] ?? $name),
            ];
        }

        return $schedules;
    }

    public function register_jobs(): void
    {
        foreach ((array) ($this->config['jobs'] ?? []) as $job) {
            $hook = (string) ($job['hook'] ?? '');
            $recurrence = (string) ($job['recurrence'] ?? 'hourly');

            if ('' === $hook || wp_next_scheduled($hook)) {
                continue;
            }

            $this->schedule_recurring($hook, time() + MINUTE_IN_SECONDS, $recurrence);
        }
    }

    /**
     * @param array<int, mixed> $args
     */
    public function schedule_single(string $hook, int $timestamp, array $args = []): void
    {
        if (! wp_next_scheduled($hook, $args)) {
            wp_schedule_single_event($timestamp, $hook, $args);
        }
    }

    /**
     * @param array<int, mixed> $args
     */
    public function schedule_recurring(string $hook, int $timestamp, string $recurrence, array $args = []): void
    {
        if (! wp_next_scheduled($hook, $args)) {
            wp_schedule_event($timestamp, $recurrence, $hook, $args);
        }
    }

    public function clear(string $hook): void
    {
        wp_clear_scheduled_hook($hook);
    }
}
