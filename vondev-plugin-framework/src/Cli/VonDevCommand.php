<?php
/**
 * WP-CLI commands for VonDev developer experience.
 *
 * @package VonDev\Plugin\Cli
 */

declare(strict_types=1);

namespace VonDev\Plugin\Cli;

use VonDev\Plugin\Cli\Generators\PluginGenerator;
use VonDev\Plugin\Cli\Generators\PluginGenerationOptions;
use VonDev\Plugin\Cli\Generators\StubGenerator;
use VonDev\Plugin\Docs\DocumentationGenerator;

final class VonDevCommand
{
    private StubGenerator $generator;

    public function __construct()
    {
        $this->generator = new StubGenerator();
    }

    /**
     * Generate a service class.
     *
     * ## EXAMPLES
     *
     *     wp vondev make:service BookingService
     *
     * @param array<int, string> $args
     */
    public function make_service(array $args): void
    {
        $this->make('service', $args);
    }

    /**
     * Generate a repository class.
     *
     * @param array<int, string> $args
     */
    public function make_repository(array $args): void
    {
        $this->make('repository', $args);
    }

    /**
     * Generate a validator class.
     *
     * @param array<int, string> $args
     */
    public function make_validator(array $args): void
    {
        $this->make('validator', $args);
    }

    /**
     * Generate an event class.
     *
     * @param array<int, string> $args
     */
    public function make_event(array $args): void
    {
        $this->make('event', $args);
    }

    /**
     * Generate a listener class.
     *
     * @param array<int, string> $args
     */
    public function make_listener(array $args): void
    {
        $this->make('listener', $args);
    }

    /**
     * Generate a middleware class.
     *
     * @param array<int, string> $args
     */
    public function make_middleware(array $args): void
    {
        $this->make('middleware', $args);
    }

    /**
     * Generate a REST controller class.
     *
     * @param array<int, string> $args
     */
    public function make_rest(array $args): void
    {
        $this->make('rest', $args);
    }

    /**
     * Generate an AJAX controller class.
     *
     * @param array<int, string> $args
     */
    public function make_ajax(array $args): void
    {
        $this->make('ajax', $args);
    }

    /**
     * Generate an integration class.
     *
     * @param array<int, string> $args
     */
    public function make_integration(array $args): void
    {
        $this->make('integration', $args);
    }

    /**
     * Generate a shortcode class.
     *
     * @param array<int, string> $args
     */
    public function make_shortcode(array $args): void
    {
        $this->make('shortcode', $args);
    }

    /**
     * Generate a custom post type service class.
     *
     * @param array<int, string> $args
     */
    public function make_cpt(array $args): void
    {
        $this->make('cpt', $args);
    }

    /**
     * Generate a taxonomy service class.
     *
     * @param array<int, string> $args
     */
    public function make_taxonomy(array $args): void
    {
        $this->make('taxonomy', $args);
    }

    /**
     * Generate a widget class.
     *
     * @param array<int, string> $args
     */
    public function make_widget(array $args): void
    {
        $this->make('widget', $args);
    }

    /**
     * Generate framework documentation.
     */
    public function docs(): void
    {
        $file = (new DocumentationGenerator())->generate();
        \WP_CLI::success('Documentation generated: ' . $file);
    }

    /**
     * Generate a starter plugin copy.
     *
     * @param array<int, string> $args
     * @param array<string, mixed> $assoc_args
     */
    public function make_plugin(array $args, array $assoc_args = []): void
    {
        $name = $args[0] ?? '';
        $destination = $args[1] ?? null;
        $production = (bool) ($assoc_args['production'] ?? false);

        if ('' === $name) {
            \WP_CLI::error('Please provide a plugin name.');
        }

        try {
            $target = (new PluginGenerator())->generate($name, $destination, new PluginGenerationOptions($production));
            \WP_CLI::success('Plugin generated: ' . $target);

            if ($production) {
                \WP_CLI::log('Production mode excluded dev-only docs, tests, local CLI, and generator classes.');
                \WP_CLI::log('Run composer install inside the generated plugin before upload if you need Composer autoload files.');
            } else {
                \WP_CLI::log('Run composer install and npm install inside the generated plugin before development.');
            }
        } catch (\Throwable $throwable) {
            \WP_CLI::error($throwable->getMessage());
        }
    }

    /**
     * @param array<int, string> $args
     */
    private function make(string $type, array $args): void
    {
        $name = $args[0] ?? '';

        if ('' === $name) {
            \WP_CLI::error('Please provide a class name.');
        }

        try {
            $file = $this->generator->generate($type, $name);
            \WP_CLI::success('Generated: ' . $file);
        } catch (\Throwable $throwable) {
            \WP_CLI::error($throwable->getMessage());
        }
    }
}
