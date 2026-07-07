<?php
/**
 * Frontend behavior registration.
 *
 * @package VonDev\Plugin\Frontend
 */

declare(strict_types=1);

namespace VonDev\Plugin\Frontend;

final class Frontend
{
    public function render_footer_marker(): void
    {
        if (! defined('WP_DEBUG') || true !== WP_DEBUG) {
            return;
        }

        echo "\n" . '<!-- Platform Integration loaded -->' . "\n";
    }
}
