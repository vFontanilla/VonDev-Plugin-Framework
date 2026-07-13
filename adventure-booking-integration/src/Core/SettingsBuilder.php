<?php
/**
 * Reusable WordPress Settings API builder.
 *
 * @package VonDev\AdventureBookingIntegration\Core
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Core;

use VonDev\AdventureBookingIntegration\Helpers\Sanitizer;
use VonDev\AdventureBookingIntegration\Interfaces\ServiceInterface;

final class SettingsBuilder implements ServiceInterface
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(private readonly array $config)
    {
    }

    public function register(): void
    {
        register_setting(
            $this->option_group(),
            $this->option_name(),
            [
                'sanitize_callback' => [$this, 'sanitize'],
                'type' => 'array',
                'default' => $this->defaults(),
            ]
        );

        foreach ($this->sections() as $section) {
            add_settings_section(
                (string) $section['id'],
                (string) $section['title'],
                [$this, 'render_section'],
                $this->page(),
                ['description' => (string) ($section['description'] ?? '')]
            );

            foreach ((array) ($section['fields'] ?? []) as $field) {
                add_settings_field(
                    (string) $field['id'],
                    (string) $field['label'],
                    [$this, 'render_field'],
                    $this->page(),
                    (string) $section['id'],
                    ['field' => $field]
                );
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function sanitize(mixed $input): array
    {
        $input = is_array($input) ? $input : [];
        $output = [];

        foreach ($this->fields() as $field) {
            $id = (string) $field['id'];
            $type = (string) ($field['type'] ?? 'text');
            $value = $input[$id] ?? null;

            $output[$id] = match ($type) {
                'checkbox' => null === $value ? 0 : 1,
                'number' => is_numeric($value) ? (float) $value : (float) ($field['default'] ?? 0),
                'email' => sanitize_email((string) $value),
                'url' => esc_url_raw((string) $value),
                'media' => absint($value),
                'textarea' => sanitize_textarea_field((string) $value),
                'repeater' => $this->sanitize_repeater($value),
                'select' => $this->sanitize_select($value, (array) ($field['options'] ?? []), $field['default'] ?? ''),
                default => Sanitizer::text((string) $value),
            };
        }

        return $output;
    }

    /**
     * @param array<string, mixed> $args
     */
    public function render_section(array $args): void
    {
        $description = (string) ($args['description'] ?? '');

        if ('' !== $description) {
            echo '<p>' . esc_html($description) . '</p>';
        }
    }

    /**
     * @param array<string, mixed> $args
     */
    public function render_field(array $args): void
    {
        $field = (array) ($args['field'] ?? []);
        $id = (string) ($field['id'] ?? '');
        $type = (string) ($field['type'] ?? 'text');
        $value = $this->value($id, $field['default'] ?? '');
        $name = $this->option_name() . '[' . $id . ']';
        $html_id = $this->field_id($id);

        match ($type) {
            'checkbox' => $this->render_checkbox($name, $html_id, $value),
            'select' => $this->render_select($name, $html_id, (string) $value, (array) ($field['options'] ?? [])),
            'number' => $this->render_number($name, $html_id, $value),
            'email' => $this->render_input('email', $name, $html_id, (string) $value),
            'url' => $this->render_input('url', $name, $html_id, (string) $value),
            'media' => $this->render_number($name, $html_id, $value),
            'textarea' => $this->render_textarea($name, $html_id, (string) $value),
            default => $this->render_text($name, $html_id, (string) $value),
        };

        if (! empty($field['description'])) {
            echo '<p class="description">' . esc_html((string) $field['description']) . '</p>';
        }
    }

    public function option_group(): string
    {
        return (string) ($this->config['option_group'] ?? 'vondev_adventure_booking_integration');
    }

    public function option_name(): string
    {
        return (string) ($this->config['option_name'] ?? 'vondev_adventure_booking_integration_options');
    }

    public function page(): string
    {
        return (string) ($this->config['page'] ?? 'adventure-booking-integration');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function sections(): array
    {
        return (array) ($this->config['sections'] ?? []);
    }

    public function render_configured_section(string $section_id): void
    {
        foreach ($this->sections() as $section) {
            if ((string) ($section['id'] ?? '') !== $section_id) {
                continue;
            }

            $title = (string) ($section['title'] ?? '');
            $description = (string) ($section['description'] ?? '');

            if ('' !== $title) {
                echo '<h2>' . esc_html($title) . '</h2>';
            }

            if ('' !== $description) {
                echo '<p>' . esc_html($description) . '</p>';
            }

            echo '<table class="form-table" role="presentation"><tbody>';

            foreach ((array) ($section['fields'] ?? []) as $field) {
                $field = (array) $field;
                $id = (string) ($field['id'] ?? '');
                $label = (string) ($field['label'] ?? $id);

                echo '<tr>';
                echo '<th scope="row">';

                if ('' !== $id) {
                    printf(
                        '<label for="%s">%s</label>',
                        esc_attr($this->field_id($id)),
                        esc_html($label)
                    );
                } else {
                    echo esc_html($label);
                }

                echo '</th>';
                echo '<td>';
                $this->render_field(['field' => $field]);
                echo '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';

            return;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fields(): array
    {
        $fields = [];

        foreach ($this->sections() as $section) {
            foreach ((array) ($section['fields'] ?? []) as $field) {
                $fields[] = (array) $field;
            }
        }

        return $fields;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaults(): array
    {
        $defaults = [];

        foreach ($this->fields() as $field) {
            $defaults[(string) $field['id']] = $field['default'] ?? '';
        }

        return $defaults;
    }

    /**
     * @return mixed
     */
    private function value(string $id, mixed $default): mixed
    {
        $options = get_option($this->option_name(), []);

        if (! is_array($options)) {
            return $default;
        }

        return $options[$id] ?? $default;
    }

    /**
     * @param array<string, string> $options
     *
     * @return mixed
     */
    private function sanitize_select(mixed $value, array $options, mixed $default): mixed
    {
        return array_key_exists((string) $value, $options) ? (string) $value : $default;
    }

    /**
     * @return array<int, string>
     */
    private function sanitize_repeater(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(
            array_filter(
                array_map(
                    static fn (mixed $item): string => sanitize_text_field((string) $item),
                    $value
                )
            )
        );
    }

    private function field_id(string $id): string
    {
        return $this->option_name() . '_' . $id;
    }

    private function render_text(string $name, string $id, string $value): void
    {
        $this->render_input('text', $name, $id, $value);
    }

    private function render_input(string $type, string $name, string $id, string $value): void
    {
        printf(
            '<input type="%s" class="regular-text" id="%s" name="%s" value="%s" />',
            esc_attr($type),
            esc_attr($id),
            esc_attr($name),
            esc_attr($value)
        );
    }

    private function render_number(string $name, string $id, mixed $value): void
    {
        printf(
            '<input type="number" class="small-text" id="%s" name="%s" value="%s" />',
            esc_attr($id),
            esc_attr($name),
            esc_attr((string) $value)
        );
    }

    private function render_textarea(string $name, string $id, string $value): void
    {
        printf(
            '<textarea class="large-text" rows="5" id="%s" name="%s">%s</textarea>',
            esc_attr($id),
            esc_attr($name),
            esc_textarea($value)
        );
    }

    private function render_checkbox(string $name, string $id, mixed $value): void
    {
        printf(
            '<label for="%s"><input type="checkbox" id="%s" name="%s" value="1" %s /> %s</label>',
            esc_attr($id),
            esc_attr($id),
            esc_attr($name),
            checked(1, (int) $value, false),
            esc_html__('Enabled', 'adventure-booking-integration')
        );
    }

    /**
     * @param array<string, string> $options
     */
    private function render_select(string $name, string $id, string $value, array $options): void
    {
        printf('<select id="%s" name="%s">', esc_attr($id), esc_attr($name));

        foreach ($options as $option_value => $label) {
            printf(
                '<option value="%s" %s>%s</option>',
                esc_attr((string) $option_value),
                selected($value, (string) $option_value, false),
                esc_html((string) $label)
            );
        }

        echo '</select>';
    }
}
