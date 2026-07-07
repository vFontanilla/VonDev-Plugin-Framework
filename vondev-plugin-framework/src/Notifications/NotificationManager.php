<?php
/**
 * Sends notifications through configured channels.
 *
 * @package VonDev\Plugin\Notifications
 */

declare(strict_types=1);

namespace VonDev\Plugin\Notifications;

use VonDev\Plugin\Core\Logger;
use VonDev\Plugin\Interfaces\NotificationChannelInterface;

final class NotificationManager
{
    /**
     * @param array<string, class-string<NotificationChannelInterface>|NotificationChannelInterface> $channels
     */
    public function __construct(
        private readonly array $channels = [],
        private readonly string $default = 'log'
    ) {
    }

    public function send(Notification $notification, ?string $channel = null): void
    {
        $channel_key = $channel ?? $this->default;
        $configured_channel = $this->channels[$channel_key] ?? null;

        if (null === $configured_channel) {
            Logger::error('Notification channel is not configured.', ['channel' => $channel_key]);
            return;
        }

        $instance = is_string($configured_channel) ? new $configured_channel() : $configured_channel;

        if (! $instance instanceof NotificationChannelInterface) {
            Logger::error('Invalid notification channel.', ['channel' => $channel_key]);
            return;
        }

        $instance->send($notification);
    }
}
