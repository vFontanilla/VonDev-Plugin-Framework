<?php
/**
 * Sends notifications to the debug log.
 *
 * @package VonDev\Plugin\Notifications
 */

declare(strict_types=1);

namespace VonDev\Plugin\Notifications;

use VonDev\Plugin\Core\Logger;
use VonDev\Plugin\Interfaces\NotificationChannelInterface;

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
