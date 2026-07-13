<?php
/**
 * Asset registration and loading.
 *
 * @package VonDev\Plugin\Core
 */

declare(strict_types=1);

namespace VonDev\Plugin\Core;

final class Assets
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private readonly array $config = [])
    {
    }

    public function enqueue_admin_assets(): void
    {
        wp_enqueue_style(
            'vondev-plugin-framework-admin',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/css/admin.css',
            [],
            VONDEV_PLUGIN_FRAMEWORK_VERSION
        );

        wp_enqueue_script(
            'vondev-plugin-framework-admin',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/js/admin.js',
            ['jquery'],
            VONDEV_PLUGIN_FRAMEWORK_VERSION,
            true
        );

        $this->localize('vondev-plugin-framework-admin', 'admin');
        $this->enqueue_configured_assets('admin');
    }

    public function enqueue_public_assets(): void
    {
        wp_enqueue_style(
            'vondev-plugin-framework-public',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/css/public.css',
            [],
            VONDEV_PLUGIN_FRAMEWORK_VERSION
        );

        wp_enqueue_script(
            'vondev-plugin-framework-public',
            VONDEV_PLUGIN_FRAMEWORK_URL . 'assets/js/public.js',
            ['jquery'],
            VONDEV_PLUGIN_FRAMEWORK_VERSION,
            true
        );

        $this->localize('vondev-plugin-framework-public', 'public');
        $this->enqueue_configured_assets('public');
    }

    private function localize(string $handle, string $context): void
    {
        wp_localize_script(
            $handle,
            'VonDevPluginFramework',
            [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'context' => $context,
                'nonce' => wp_create_nonce('vondev_plugin_framework'),
                'restUrl' => esc_url_raw(rest_url('vondev/v1')),
            ]
        );
    }

    private function enqueue_configured_assets(string $context): void
    {
        $assets = (array) ($this->config[$context] ?? []);

        foreach ((array) ($assets['styles'] ?? []) as $style) {
            $this->enqueue_configured_style((array) $style);
        }

        foreach ((array) ($assets['scripts'] ?? []) as $script) {
            $this->enqueue_configured_script((array) $script);
        }
    }

    /**
     * @param array<string, mixed> $style
     */
    private function enqueue_configured_style(array $style): void
    {
        $handle = (string) ($style['handle'] ?? '');
        $src = (string) ($style['src'] ?? '');

        if ('' === $handle || '' === $src) {
            Logger::error('Invalid style asset configuration.', ['style' => $style]);
            return;
        }

        wp_enqueue_style(
            $handle,
            $this->asset_url($src),
            (array) ($style['deps'] ?? []),
            $this->asset_version($style),
            (string) ($style['media'] ?? 'all')
        );
    }

    /**
     * @param array<string, mixed> $script
     */
    private function enqueue_configured_script(array $script): void
    {
        $handle = (string) ($script['handle'] ?? '');
        $src = (string) ($script['src'] ?? '');

        if ('' === $handle || '' === $src) {
            Logger::error('Invalid script asset configuration.', ['script' => $script]);
            return;
        }

        wp_enqueue_script(
            $handle,
            $this->asset_url($src),
            (array) ($script['deps'] ?? []),
            $this->asset_version($script),
            (bool) ($script['in_footer'] ?? true)
        );

        if (! empty($script['localize']) && is_array($script['localize'])) {
            $this->localize_configured_script($handle, $script['localize']);
        }
    }

    /**
     * @param array<string, mixed> $config
     */
    private function localize_configured_script(string $handle, array $config): void
    {
        $object = (string) ($config['object'] ?? '');
        $data = (array) ($config['data'] ?? []);

        if ('' === $object) {
            Logger::error('Invalid script localization configuration.', ['handle' => $handle]);
            return;
        }

        wp_localize_script($handle, $object, $data);
    }

    /**
     * @param array<string, mixed> $asset
     */
    private function asset_version(array $asset): string|bool|null
    {
        if (array_key_exists('version', $asset)) {
            $version = $asset['version'];

            return is_bool($version) || null === $version ? $version : (string) $version;
        }

        return VONDEV_PLUGIN_FRAMEWORK_VERSION;
    }

    private function asset_url(string $src): string
    {
        if (preg_match('#^(https?:)?//#', $src) || str_starts_with($src, 'data:')) {
            return $src;
        }

        return VONDEV_PLUGIN_FRAMEWORK_URL . ltrim($src, '/');
    }
}
