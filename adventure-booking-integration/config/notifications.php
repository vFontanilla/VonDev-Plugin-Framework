<?php
/**
 * Notification channel configuration.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

use VonDev\AdventureBookingIntegration\Notifications\AdminNoticeChannel;
use VonDev\AdventureBookingIntegration\Notifications\EmailChannel;
use VonDev\AdventureBookingIntegration\Notifications\LogChannel;

return [
    'channels' => [
        'admin' => AdminNoticeChannel::class,
        'email' => EmailChannel::class,
        'log' => LogChannel::class,
    ],
    'default' => 'log',
];
