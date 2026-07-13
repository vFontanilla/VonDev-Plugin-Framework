<?php
/**
 * Loads plugin templates with scoped data.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

final class TemplateLoader
{
    public function __construct(private readonly string $base_path)
    {
    }

    /**
     * @param array<string, mixed> $data Template variables.
     */
    public function render(string $template, array $data = [], bool $echo = true): string
    {
        $file = $this->resolve($template);

        if (null === $file) {
            Logger::error('Template not found.', ['template' => $template]);

            return '';
        }

        ob_start();
        extract($data, EXTR_SKIP);
        require $file;
        $content = (string) ob_get_clean();

        if ($echo) {
            echo $content;
        }

        return $content;
    }

    /**
     * @param array<string, mixed> $data Template variables.
     */
    public function fetch(string $template, array $data = []): string
    {
        return $this->render($template, $data, false);
    }

    public function exists(string $template): bool
    {
        return null !== $this->resolve($template);
    }

    private function resolve(string $template): ?string
    {
        $template = ltrim($template, '/');
        $file = trailingslashit($this->base_path) . $template;

        if (! str_ends_with($file, '.php')) {
            $file .= '.php';
        }

        $real_base = realpath($this->base_path);
        $real_file = realpath($file);

        if (false === $real_base || false === $real_file || ! str_starts_with($real_file, $real_base)) {
            return null;
        }

        return $real_file;
    }
}
