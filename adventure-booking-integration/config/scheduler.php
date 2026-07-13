<?php
/**
 * Scheduler configuration.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

return [
    'schedules' => [
        'vondev_five_minutes' => [
            'interval' => 5 * MINUTE_IN_SECONDS,
            'display' => __('Every five minutes', 'adventure-booking-integration'),
        ],
    ],
    'jobs' => [],
];
