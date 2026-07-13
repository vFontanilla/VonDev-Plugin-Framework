<?php
/**
 * Sends notifications as admin notices.
 *
 * @package VonDev\AdventureBookingIntegration\Notifications
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Notifications;

use VonDev\AdventureBookingIntegration\Interfaces\NotificationChannelInterface;

final class AdminNoticeChannel implements NotificationChannelInterface
{
    public function send(Notification $notification): void
    {
        add_action(
            'admin_notices',
            static function () use ($notification): void {
                $class = 'notice notice-info';

                if ('error' === $notification->level()) {
                    $class = 'notice notice-error';
                }

                if ('success' === $notification->level()) {
                    $class = 'notice notice-success';
                }

                printf(
                    '<div class="%s"><p><strong>%s</strong> %s</p></div>',
                    esc_attr($class),
                    esc_html($notification->subject()),
                    esc_html($notification->message())
                );
            }
        );
    }
}
