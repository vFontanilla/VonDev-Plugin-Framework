<?php
/**
 * Generates namespace-safe plugin copies from the framework.
 *
 * @package VonDev\AdventureBookingIntegration\Cli\Generators
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Cli\Generators;

final class PluginGenerator
{
    private string $source_path;

    /**
     * @var string[]
     */
    private array $skip_directories = [
        '.git',
        'node_modules',
        'vendor',
    ];

    /**
     * @var string[]
     */
    private array $skip_files = [
        'composer.lock',
        'package-lock.json',
        'docs/framework-reference.md',
    ];

    public function __construct(?string $source_path = null)
    {
        $this->source_path = $this->untrailingslashit($source_path ?? VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH);
    }

    public function generate(string $name, ?string $destination = null): string
    {
        $profile = new PluginProfile($name);
        $source = $this->source_path;
        $target = $destination ? $this->resolve_destination($destination, $source) : dirname($source) . DIRECTORY_SEPARATOR . $profile->slug;

        $parent = dirname($target);

        if ('.' !== $parent && ! is_dir($parent)) {
            throw new \RuntimeException('Target parent directory does not exist: ' . $parent);
        }

        $real_parent = '.' === $parent ? '.' : (realpath($parent) ?: $parent);
        $target = '.' === $real_parent ? basename($target) : $real_parent . DIRECTORY_SEPARATOR . basename($target);

        if (file_exists($target)) {
            throw new \RuntimeException('Target already exists: ' . $target);
        }

        if ($this->is_inside_source($source, $target)) {
            throw new \RuntimeException('Target cannot be inside the framework source directory.');
        }

        $this->mkdir($target);
        $this->copy_directory($source, $target, $profile);
        $this->create_dependency_placeholders($target);

        return $target;
    }

    private function copy_directory(string $source, string $target, PluginProfile $profile): void
    {
        $items = scandir($source);

        if (false === $items) {
            throw new \RuntimeException('Unable to read source directory: ' . $source);
        }

        foreach ($items as $item) {
            if ('.' === $item || '..' === $item) {
                continue;
            }

            $source_path = $source . DIRECTORY_SEPARATOR . $item;
            $relative_path = ltrim(str_replace($this->source_path, '', $source_path), '\\/');

            if ($this->should_skip($relative_path, is_dir($source_path))) {
                continue;
            }

            $target_name = $this->target_name($item, $profile);
            $target_path = $target . DIRECTORY_SEPARATOR . $target_name;

            if (is_dir($source_path)) {
                $this->mkdir($target_path);
                $this->copy_directory($source_path, $target_path, $profile);
                continue;
            }

            $this->copy_file($source_path, $target_path, $profile);
        }
    }

    private function copy_file(string $source, string $target, PluginProfile $profile): void
    {
        $content = file_get_contents($source);

        if (false === $content) {
            throw new \RuntimeException('Unable to read file: ' . $source);
        }

        if ($this->is_text_file($source)) {
            $content = $this->replace_tokens($content, $profile);
        }

        file_put_contents($target, $content);
    }

    private function replace_tokens(string $content, PluginProfile $profile): string
    {
        $replacements = [
            'Adventure Booking Integration' => $profile->name,
            'VonDev Plugin ' . 'Framework' => $profile->name,
            'adventure-booking-integration' => $profile->slug,
            'vondev_adventure_booking_integration' => $profile->function_prefix,
            'VonDevAdventureBookingIntegration' => $profile->js_object,
            'VONDEV_ADVENTURE_BOOKING_INTEGRATION' => $profile->constant_prefix,
            'VonDev\\\\Plugin' => str_replace('\\', '\\\\', $profile->namespace),
            'VonDev\\AdventureBookingIntegration' => $profile->namespace,
            'adventure-booking-integration/v1' => $profile->rest_namespace,
            'vondev_adventure_booking_integration_example' => $profile->function_prefix . '_example',
            'vondev_adventure_booking_integration:admin-ready' => $profile->function_prefix . ':admin-ready',
            'vondev_adventure_booking_integration:public-ready' => $profile->function_prefix . ':public-ready',
            'vondev/adventure-booking-integration' => $profile->composer_name,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    private function target_name(string $name, PluginProfile $profile): string
    {
        if ('adventure-booking-integration.php' === $name) {
            return $profile->slug . '.php';
        }

        return str_replace('adventure-booking-integration', $profile->slug, $name);
    }

    private function should_skip(string $relative_path, bool $is_directory): bool
    {
        $normalized = str_replace('\\', '/', $relative_path);
        $first_segment = strtok($normalized, '/');

        if ($is_directory && in_array($first_segment, $this->skip_directories, true)) {
            return true;
        }

        return in_array($normalized, $this->skip_files, true);
    }

    private function is_text_file(string $file): bool
    {
        if ('vondev' === basename($file)) {
            return true;
        }

        $extension = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));

        return in_array(
            $extension,
            ['php', 'md', 'json', 'xml', 'dist', 'yml', 'yaml', 'css', 'js', 'txt'],
            true
        ) || str_ends_with($file, '.gitignore') || str_ends_with($file, '.prettierrc');
    }

    private function is_inside_source(string $source, string $target): bool
    {
        $source = rtrim(str_replace('\\', '/', $source), '/') . '/';
        $target = rtrim(str_replace('\\', '/', $target), '/') . '/';

        return str_starts_with($target, $source);
    }

    private function create_dependency_placeholders(string $target): void
    {
        $vendor = $target . DIRECTORY_SEPARATOR . 'vendor';

        if (! is_dir($vendor)) {
            $this->mkdir($vendor);
        }

        file_put_contents($vendor . DIRECTORY_SEPARATOR . '.gitkeep', '');
    }

    private function untrailingslashit(string $path): string
    {
        return rtrim($path, '\\/');
    }

    private function resolve_destination(string $destination, string $source): string
    {
        $destination = $this->untrailingslashit($destination);

        if ($this->is_absolute_path($destination)) {
            return $destination;
        }

        return $destination;
    }

    private function is_absolute_path(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, '\\')
            || 1 === preg_match('/^[A-Za-z]:[\\\\\\/]/', $path);
    }

    private function mkdir(string $path): void
    {
        if (is_dir($path)) {
            return;
        }

        if (! mkdir($path, 0777, true) && ! is_dir($path)) {
            throw new \RuntimeException('Unable to create directory: ' . $path);
        }
    }
}
