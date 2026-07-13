<?php
/**
 * Lightweight debug logger.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class Logger
{
    public static function info(string $message, array $context = []): void
    {
        self::write('info', $message, $context);
    }

    public static function warning(string $message, array $context = []): void
    {
        self::write('warning', $message, $context);
    }

    public static function error(string $message, array $context = []): void
    {
        self::write('error', $message, $context);
    }

    public static function debug(string $message, array $context = []): void
    {
        self::write('debug', $message, $context);
    }

    private static function write(string $level, string $message, array $context): void
    {
        if (! defined('WP_DEBUG') || true !== WP_DEBUG) {
            return;
        }

        $entry = sprintf('[VonDev][%s] %s', strtoupper($level), $message);

        if ([] !== $context) {
            $entry .= ' ' . wp_json_encode($context);
        }

        error_log($entry);
    }
}
