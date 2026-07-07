<?php
/**
 * Scheduler configuration.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

return [
    'schedules' => [
        'vondev_five_minutes' => [
            'interval' => 5 * MINUTE_IN_SECONDS,
            'display' => __('Every five minutes', 'vondev-plugin-framework'),
        ],
    ],
    'jobs' => [],
];
