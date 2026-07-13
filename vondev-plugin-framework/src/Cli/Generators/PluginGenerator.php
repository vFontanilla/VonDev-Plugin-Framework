<?php
/**
 * Generates namespace-safe plugin copies from the framework.
 *
 * @package VonDev\Plugin\Cli\Generators
 */

declare(strict_types=1);

namespace VonDev\Plugin\Cli\Generators;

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

    /**
     * @var string[]
     */
    private array $production_skip_directories = [
        '.ai',
        'bin',
        'docs',
        'src/Cli',
        'src/Docs',
        'tests',
    ];

    /**
     * @var string[]
     */
    private array $production_skip_files = [
        'package.json',
        'phpcs.xml.dist',
        'phpunit.xml.dist',
    ];

    private PluginGenerationOptions $options;

    public function __construct(?string $source_path = null)
    {
        $this->source_path = $this->untrailingslashit($source_path ?? VONDEV_PLUGIN_FRAMEWORK_PATH);
    }

    public function generate(string $name, ?string $destination = null, ?PluginGenerationOptions $options = null): string
    {
        $this->options = $options ?? new PluginGenerationOptions();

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
            $content = $this->apply_generation_mode($content, basename($target), $profile);
        }

        file_put_contents($target, $content);
    }

    private function replace_tokens(string $content, PluginProfile $profile): string
    {
        $replacements = [
            'Platform Integration' => $profile->name,
            'VonDev Plugin ' . 'Framework' => $profile->name,
            'vondev-plugin-framework' => $profile->slug,
            'vondev_plugin_framework' => $profile->function_prefix,
            'VonDevPluginFramework' => $profile->js_object,
            'VONDEV_PLUGIN_FRAMEWORK' => $profile->constant_prefix,
            "WP_CLI::add_command('vondev" => "WP_CLI::add_command('" . $profile->slug,
            'VonDev\\\\Plugin' => str_replace('\\', '\\\\', $profile->namespace),
            'VonDev\\Plugin' => $profile->namespace,
            'vondev/v1' => $profile->rest_namespace,
            'vondev_example' => $profile->function_prefix . '_example',
            'vondev_google_sheets_test' => $profile->function_prefix . '_google_sheets_test',
            'vondev:admin-ready' => $profile->function_prefix . ':admin-ready',
            'vondev:public-ready' => $profile->function_prefix . ':public-ready',
            'platform-integration' => $profile->slug,
            'vondev/plugin-framework' => $profile->composer_name,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    private function target_name(string $name, PluginProfile $profile): string
    {
        if ('vondev-plugin-framework.php' === $name) {
            return $profile->slug . '.php';
        }

        return str_replace('vondev-plugin-framework', $profile->slug, $name);
    }

    private function should_skip(string $relative_path, bool $is_directory): bool
    {
        $normalized = str_replace('\\', '/', $relative_path);
        $first_segment = strtok($normalized, '/');

        if ($is_directory && in_array($first_segment, $this->skip_directories, true)) {
            return true;
        }

        if (in_array($normalized, $this->skip_files, true)) {
            return true;
        }

        if (! $this->options->production) {
            return false;
        }

        if ($is_directory && $this->path_matches($normalized, $this->production_skip_directories)) {
            return true;
        }

        return in_array($normalized, $this->production_skip_files, true);
    }

    private function apply_generation_mode(string $content, string $target_name, PluginProfile $profile): string
    {
        if (! $this->options->production) {
            return $content;
        }

        if ('composer.json' === $target_name) {
            return $this->production_composer_json($content);
        }

        if ($target_name !== $profile->slug . '.php') {
            return $content;
        }

        $content = (string) preg_replace(
            '/^use\s+' . preg_quote($profile->namespace . '\\Cli\\VonDevCommand', '/') . ';\R/m',
            '',
            $content
        );

        $wp_cli_block = "\nif (defined('WP_CLI') && WP_CLI) {";
        $position = strpos($content, $wp_cli_block);

        if (false === $position) {
            return $content;
        }

        return rtrim(substr($content, 0, $position)) . "\n";
    }

    private function production_composer_json(string $content): string
    {
        $composer = json_decode($content, true);

        if (! is_array($composer)) {
            return $content;
        }

        unset($composer['autoload-dev'], $composer['require-dev'], $composer['scripts']);

        if (isset($composer['config']) && is_array($composer['config'])) {
            unset($composer['config']['allow-plugins']);

            if ([] === $composer['config']) {
                unset($composer['config']);
            }
        }

        $encoded = json_encode($composer, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return is_string($encoded) ? $encoded . "\n" : $content;
    }

    /**
     * @param array<int, string> $paths
     */
    private function path_matches(string $path, array $paths): bool
    {
        foreach ($paths as $skipped_path) {
            if ($path === $skipped_path || str_starts_with($path, $skipped_path . '/')) {
                return true;
            }
        }

        return false;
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
