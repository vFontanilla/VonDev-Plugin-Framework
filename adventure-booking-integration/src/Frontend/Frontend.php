<?php
/**
 * Frontend behavior registration.
 *
 * @package VonDev\AdventureBookingIntegration\Frontend
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Frontend;

final class Frontend
{
    public function render_footer_marker(): void
    {
        if (! defined('WP_DEBUG') || true !== WP_DEBUG) {
            return;
        }

        echo "\n" . '<!-- Adventure Booking Integration loaded -->' . "\n";
    }
}
