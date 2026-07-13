<?php
/**
 * Example AJAX endpoint.
 *
 * @package VonDev\AdventureBookingIntegration\Ajax
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Ajax;

use VonDev\AdventureBookingIntegration\Middleware\NonceMiddleware;
use VonDev\AdventureBookingIntegration\Middleware\Pipeline;

final class ExampleAjax extends AjaxController
{
    public function handle(): void
    {
        $this->run_middleware(
            new Pipeline(
                [
                    new NonceMiddleware('vondev_adventure_booking_integration'),
                ]
            ),
            $this->request()
        );

        $this->success(
            [
                'message' => __('Authenticated AJAX request handled.', 'adventure-booking-integration'),
            ]
        );
    }

    public function handle_public(): void
    {
        $this->run_middleware(
            new Pipeline(
                [
                    new NonceMiddleware('vondev_adventure_booking_integration'),
                ]
            ),
            $this->request()
        );

        $this->success(
            [
                'message' => __('Public AJAX request handled.', 'adventure-booking-integration'),
            ]
        );
    }
}
