<?php
/**
 * Sends notifications to the debug log.
 *
 * @package VonDev\AdventureBookingIntegration\Notifications
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Notifications;

use VonDev\AdventureBookingIntegration\Core\Logger;
use VonDev\AdventureBookingIntegration\Interfaces\NotificationChannelInterface;

final class LogChannel implements NotificationChannelInterface
{
    public function send(Notification $notification): void
    {
        Logger::info(
            $notification->subject() . ': ' . $notification->message(),
            [
                'level' => $notification->level(),
                'data' => $notification->data(),
            ]
        );
    }
}
