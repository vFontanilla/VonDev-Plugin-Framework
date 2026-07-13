<?php
/**
 * REST health endpoint.
 *
 * @package VonDev\AdventureBookingIntegration\Rest
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Rest;

use WP_REST_Request;
use WP_REST_Response;

final class HealthController extends RestController
{
    public function register_routes(): void
    {
        register_rest_route(
            'adventure-booking-integration/v1',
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
                'name' => 'Adventure Booking Integration',
                'status' => 'ok',
                'version' => VONDEV_ADVENTURE_BOOKING_INTEGRATION_VERSION,
            ]
        );
    }
}
