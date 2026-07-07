<?php
/**
 * Contract for notification channels.
 *
 * @package VonDev\Plugin\Interfaces
 */

declare(strict_types=1);

namespace VonDev\Plugin\Interfaces;

use VonDev\Plugin\Notifications\Notification;

interface NotificationChannelInterface
{
    public function send(Notification $notification): void;
}
