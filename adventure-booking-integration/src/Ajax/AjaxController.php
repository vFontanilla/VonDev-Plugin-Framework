<?php
/**
 * Base AJAX controller.
 *
 * @package VonDev\AdventureBookingIntegration\Ajax
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Ajax;

use VonDev\AdventureBookingIntegration\Middleware\Pipeline;

abstract class AjaxController
{
    /**
     * @param array<string, mixed> $data
     */
    protected function success(array $data = [], int $status = 200): void
    {
        wp_send_json_success($data, $status);
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function error(string $message, int $status = 400, array $data = []): void
    {
        wp_send_json_error(
            [
                'message' => $message,
                'data' => $data,
            ],
            $status
        );
    }

    /**
     * @param array<string, mixed> $request
     */
    protected function run_middleware(Pipeline $pipeline, array $request): void
    {
        $result = $pipeline->process($request);

        if ($result->passed()) {
            return;
        }

        $this->error($result->message(), $result->status());
    }

    /**
     * @return array<string, mixed>
     */
    protected function request(): array
    {
        return wp_unslash($_REQUEST);
    }
}
