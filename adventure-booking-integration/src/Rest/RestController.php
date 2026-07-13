<?php
/**
 * Base REST controller.
 *
 * @package VonDev\AdventureBookingIntegration\Rest
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Rest;

use VonDev\AdventureBookingIntegration\Middleware\Pipeline;
use WP_Error;
use WP_REST_Response;

abstract class RestController
{
    protected string $namespace = 'adventure-booking-integration/v1';

    /**
     * @param array<string, mixed> $data
     */
    protected function success(array $data = [], int $status = 200): WP_REST_Response
    {
        return new WP_REST_Response(
            [
                'success' => true,
                'data' => $data,
            ],
            $status
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function error(string $message, int $status = 400, array $data = []): WP_Error
    {
        return new WP_Error(
            'vondev_rest_error',
            $message,
            [
                'status' => $status,
                'data' => $data,
            ]
        );
    }

    /**
     * @param array<string, mixed> $request
     */
    protected function middleware(Pipeline $pipeline, array $request): true|WP_Error
    {
        $result = $pipeline->process($request);

        if ($result->passed()) {
            return true;
        }

        return $this->error($result->message(), $result->status());
    }
}
