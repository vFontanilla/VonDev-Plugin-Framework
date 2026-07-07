<?php
/**
 * Sends notifications by email.
 *
 * @package VonDev\Plugin\Notifications
 */

declare(strict_types=1);

namespace VonDev\Plugin\Notifications;

use VonDev\Plugin\Interfaces\NotificationChannelInterface;

final class EmailChannel implements NotificationChannelInterface
{
    public function send(Notification $notification): void
    {
        $to = (string) get_option('admin_email');

        if ('' === $to) {
            return;
        }

        wp_mail($to, $notification->subject(), $notification->message());
    }
}
