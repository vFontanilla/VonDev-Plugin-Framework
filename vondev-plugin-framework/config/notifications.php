<?php
/**
 * Notification channel configuration.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

use VonDev\Plugin\Notifications\AdminNoticeChannel;
use VonDev\Plugin\Notifications\EmailChannel;
use VonDev\Plugin\Notifications\LogChannel;

return [
    'channels' => [
        'admin' => AdminNoticeChannel::class,
        'email' => EmailChannel::class,
        'log' => LogChannel::class,
    ],
    'default' => 'log',
];
