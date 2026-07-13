<?php
/**
 * WordPress and PHP compatibility checks.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Compatibility
{
    public const MINIMUM_PHP = '8.2';

    public const MINIMUM_WORDPRESS = '6.0';

    public static function passes(): bool
    {
        return self::php_passes() && self::wordpress_passes();
    }

    public static function php_passes(): bool
    {
        return version_compare(PHP_VERSION, self::MINIMUM_PHP, '>=');
    }

    public static function wordpress_passes(): bool
    {
        return version_compare((string) get_bloginfo('version'), self::MINIMUM_WORDPRESS, '>=');
    }

    public static function message(): string
    {
        return sprintf(
            'Adventure Booking Integration requires PHP %1$s+ and WordPress %2$s+. Current environment: PHP %3$s, WordPress %4$s.',
            self::MINIMUM_PHP,
            self::MINIMUM_WORDPRESS,
            PHP_VERSION,
            (string) get_bloginfo('version')
        );
    }

    public static function admin_notice(): void
    {
        if (self::passes()) {
            return;
        }

        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html(self::message())
        );
    }
}
