<?php
/**
 * Contract for notification channels.
 *
 * @package VonDev\AdventureBookingIntegration\Interfaces
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Interfaces;

use VonDev\AdventureBookingIntegration\Notifications\Notification;

interface NotificationChannelInterface
{
    public function send(Notification $notification): void;
}
