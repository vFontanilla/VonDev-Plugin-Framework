<?php
/**
 * REST health endpoint.
 *
 * @package VonDev\Plugin\Rest
 */

declare(strict_types=1);

namespace VonDev\Plugin\Rest;

use WP_REST_Request;
use WP_REST_Response;

final class HealthController extends RestController
{
    public function register_routes(): void
    {
        register_rest_route(
            'vondev/v1',
            '/health',
            [
                'methods' => 'GET',
                'callback' => [$this, 'show'],
                'permission_callback' => '__return_true',
            ]
        );
    }

    public function show(WP_REST_Request $request): WP_REST_Response
    {
        return $this->success(
            [
                'name' => 'Platform Integration',
                'status' => 'ok',
                'version' => VONDEV_PLUGIN_FRAMEWORK_VERSION,
            ]
        );
    }
}
