<?php
/**
 * Sends notifications by email.
 *
 * @package VonDev\AdventureBookingIntegration\Notifications
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Notifications;

use VonDev\AdventureBookingIntegration\Interfaces\NotificationChannelInterface;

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
