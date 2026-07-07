<?php
/**
 * Shared sanitization helpers.
 *
 * @package VonDev\Plugin\Helpers
 */

declare(strict_types=1);

namespace VonDev\Plugin\Helpers;

final class Sanitizer
{
    public static function text(string $value): string
    {
        return sanitize_text_field(wp_unslash($value));
    }

    public static function key(string $value): string
    {
        return sanitize_key(wp_unslash($value));
    }
}
