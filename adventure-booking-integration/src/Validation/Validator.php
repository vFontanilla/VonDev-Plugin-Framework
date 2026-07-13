<?php
/**
 * Base request validator.
 *
 * @package VonDev\AdventureBookingIntegration\Validation
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Validation;

abstract class Validator
{
    /**
     * @var array<string, string>
     */
    protected array $errors = [];

    /**
     * @param array<string, mixed> $data
     */
    abstract public function validate(array $data): bool;

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    protected function add_error(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function required(array $data, string $field, string $message): void
    {
        if (! isset($data[$field]) || '' === trim((string) $data[$field])) {
            $this->add_error($field, $message);
        }
    }
}
