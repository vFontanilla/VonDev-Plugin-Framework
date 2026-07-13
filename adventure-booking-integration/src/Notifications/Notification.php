<?php
/**
 * Notification message value object.
 *
 * @package VonDev\AdventureBookingIntegration\Notifications
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Notifications;

final class Notification
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        private readonly string $subject,
        private readonly string $message,
        private readonly string $level = 'info',
        private readonly array $data = []
    ) {
    }

    public function subject(): string
    {
        return $this->subject;
    }

    public function message(): string
    {
        return $this->message;
    }

    public function level(): string
    {
        return $this->level;
    }

    /**
     * @return array<string, mixed>
     */
    public function data(): array
    {
        return $this->data;
    }
}
