<?php
/**
 * Admin area registration.
 *
 * @package VonDev\Plugin\Admin
 */

declare(strict_types=1);

namespace VonDev\Plugin\Admin;

use VonDev\Plugin\Core\SettingsBuilder;
use VonDev\Plugin\Core\TemplateLoader;

final class Admin
{
    public function __construct(
        private readonly TemplateLoader $templates,
        private readonly SettingsBuilder $settings_builder,
        private readonly array $pages = []
    ) {
    }

    public function register_menu(): void
    {
        add_options_page(
            __('Platform Integration', 'vondev-plugin-framework'),
            __('Platform Integration', 'vondev-plugin-framework'),
            'manage_options',
            'vondev-plugin-framework',
            [$this, 'render_settings_page']
        );

        foreach ($this->pages as $page) {
            $this->register_configured_page((array) $page);
        }
    }

    public function render_settings_page(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $this->templates->render(
            'admin-settings',
            [
                'settings_builder' => $this->settings_builder,
            ]
        );
    }

    /**
     * @param array<string, mixed> $page
     */
    private function register_configured_page(array $page): void
    {
        $page_title = (string) ($page['page_title'] ?? $page['title'] ?? '');
        $menu_title = (string) ($page['menu_title'] ?? $page_title);
        $capability = (string) ($page['capability'] ?? 'manage_options');
        $slug = (string) ($page['slug'] ?? '');
        $parent = (string) ($page['parent'] ?? 'options');

        if ('' === $page_title || '' === $menu_title || '' === $slug) {
            return;
        }

        $callback = function () use ($page, $capability): void {
            $this->render_configured_page($page, $capability);
        };

        if ('menu' === $parent) {
            add_menu_page(
                $page_title,
                $menu_title,
                $capability,
                $slug,
                $callback,
                (string) ($page['icon'] ?? ''),
                isset($page['position']) ? (float) $page['position'] : null
            );
            return;
        }

        add_submenu_page(
            'options' === $parent ? 'options-general.php' : $parent,
            $page_title,
            $menu_title,
            $capability,
            $slug,
            $callback
        );
    }

    /**
     * @param array<string, mixed> $page
     */
    private function render_configured_page(array $page, string $capability): void
    {
        if (! current_user_can($capability)) {
            return;
        }

        $template = (string) ($page['template'] ?? '');

        if ('' === $template) {
            return;
        }

        $this->templates->render(
            $template,
            [
                'page' => $page,
                'settings_builder' => $this->settings_builder,
            ]
        );
    }
}
