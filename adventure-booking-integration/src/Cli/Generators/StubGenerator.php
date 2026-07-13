<?php
/**
 * Generates framework class stubs.
 *
 * @package VonDev\AdventureBookingIntegration\Cli\Generators
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Cli\Generators;

final class StubGenerator
{
    /**
     * @var array<string, array{namespace:string, path:string, extends?:string, implements?:string, body:string}>
     */
    private array $types = [
        'service' => [
            'namespace' => 'Services',
            'path' => 'src/Services',
            'implements' => 'VonDev\\AdventureBookingIntegration\\Interfaces\\ServiceInterface',
            'body' => "    public function register(): void\n    {\n    }\n",
        ],
        'repository' => [
            'namespace' => 'Repositories',
            'path' => 'src/Repositories',
            'extends' => 'VonDev\\AdventureBookingIntegration\\Repositories\\Repository',
            'body' => '',
        ],
        'validator' => [
            'namespace' => 'Validation',
            'path' => 'src/Validation',
            'extends' => 'VonDev\\AdventureBookingIntegration\\Validation\\Validator',
            'body' => "    public function validate(array \$data): bool\n    {\n        \$this->errors = [];\n\n        return [] === \$this->errors;\n    }\n",
        ],
        'event' => [
            'namespace' => 'Events',
            'path' => 'src/Events',
            'implements' => 'VonDev\\AdventureBookingIntegration\\Interfaces\\EventInterface',
            'body' => "    public function name(): string\n    {\n        return 'custom.event';\n    }\n",
        ],
        'listener' => [
            'namespace' => 'Listeners',
            'path' => 'src/Listeners',
            'implements' => 'VonDev\\AdventureBookingIntegration\\Interfaces\\ListenerInterface',
            'body' => "    public function handle(\\VonDev\\AdventureBookingIntegration\\Interfaces\\EventInterface \$event): void\n    {\n    }\n",
        ],
        'middleware' => [
            'namespace' => 'Middleware',
            'path' => 'src/Middleware',
            'implements' => 'VonDev\\AdventureBookingIntegration\\Interfaces\\MiddlewareInterface',
            'body' => "    public function handle(array \$request): \\VonDev\\AdventureBookingIntegration\\Interfaces\\MiddlewareResultInterface\n    {\n        return \\VonDev\\AdventureBookingIntegration\\Middleware\\MiddlewareResult::pass();\n    }\n",
        ],
        'rest' => [
            'namespace' => 'Rest',
            'path' => 'src/Rest',
            'extends' => 'VonDev\\AdventureBookingIntegration\\Rest\\RestController',
            'body' => "    public function register_routes(): void\n    {\n    }\n",
        ],
        'ajax' => [
            'namespace' => 'Ajax',
            'path' => 'src/Ajax',
            'extends' => 'VonDev\\AdventureBookingIntegration\\Ajax\\AjaxController',
            'body' => "    public function handle(): void\n    {\n        \$this->success();\n    }\n",
        ],
        'integration' => [
            'namespace' => 'Integrations',
            'path' => 'src/Integrations',
            'extends' => 'VonDev\\AdventureBookingIntegration\\Integrations\\AbstractIntegration',
            'body' => "    public function name(): string\n    {\n        return 'custom';\n    }\n\n    public function is_available(): bool\n    {\n        return false;\n    }\n",
        ],
        'shortcode' => [
            'namespace' => 'Shortcodes',
            'path' => 'src/Shortcodes',
            'body' => "    public function register(): void\n    {\n    }\n",
        ],
        'cpt' => [
            'namespace' => 'Services',
            'path' => 'src/Services',
            'body' => "    public function register(): void\n    {\n    }\n",
        ],
        'taxonomy' => [
            'namespace' => 'Services',
            'path' => 'src/Services',
            'body' => "    public function register(): void\n    {\n    }\n",
        ],
        'widget' => [
            'namespace' => 'Widgets',
            'path' => 'src/Widgets',
            'body' => "    public function register(): void\n    {\n    }\n",
        ],
    ];

    public function generate(string $type, string $name): string
    {
        if (! isset($this->types[$type])) {
            throw new \InvalidArgumentException('Unknown generator type: ' . $type);
        }

        $definition = $this->types[$type];
        $class_name = $this->class_name($name);
        $directory = VONDEV_ADVENTURE_BOOKING_INTEGRATION_PATH . $definition['path'];
        $file = trailingslashit($directory) . $class_name . '.php';

        if (! is_dir($directory)) {
            wp_mkdir_p($directory);
        }

        if (file_exists($file)) {
            throw new \RuntimeException('File already exists: ' . $file);
        }

        file_put_contents($file, $this->contents($definition, $class_name));

        return $file;
    }

    /**
     * @param array{namespace:string, path:string, extends?:string, implements?:string, body:string} $definition
     */
    private function contents(array $definition, string $class_name): string
    {
        $namespace = 'VonDev\\AdventureBookingIntegration\\' . $definition['namespace'];
        $extends = isset($definition['extends']) ? ' extends \\' . $definition['extends'] : '';
        $implements = isset($definition['implements']) ? ' implements \\' . $definition['implements'] : '';
        $body = rtrim($definition['body']);

        return <<<PHP
<?php
/**
 * Generated {$class_name}.
 *
 * @package VonDev\\AdventureBookingIntegration\\{$definition['namespace']}
 */

declare(strict_types=1);

namespace {$namespace};

final class {$class_name}{$extends}{$implements}
{
{$body}
}

PHP;
    }

    private function class_name(string $name): string
    {
        $name = preg_replace('/[^A-Za-z0-9_ -]/', '', $name) ?: 'GeneratedClass';
        $parts = preg_split('/[_ -]+/', $name) ?: [$name];

        return implode('', array_map(static fn (string $part): string => ucfirst($part), $parts));
    }
}
