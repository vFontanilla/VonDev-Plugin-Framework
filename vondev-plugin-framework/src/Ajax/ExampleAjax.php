<?php
/**
 * Example AJAX endpoint.
 *
 * @package VonDev\Plugin\Ajax
 */

declare(strict_types=1);

namespace VonDev\Plugin\Ajax;

use VonDev\Plugin\Middleware\NonceMiddleware;
use VonDev\Plugin\Middleware\Pipeline;

final class ExampleAjax extends AjaxController
{
    public function handle(): void
    {
        $this->run_middleware(
            new Pipeline(
                [
                    new NonceMiddleware('vondev_plugin_framework'),
                ]
            ),
            $this->request()
        );

        $this->success(
            [
                'message' => __('Authenticated AJAX request handled.', 'vondev-plugin-framework'),
            ]
        );
    }

    public function handle_public(): void
    {
        $this->run_middleware(
            new Pipeline(
                [
                    new NonceMiddleware('vondev_plugin_framework'),
                ]
            ),
            $this->request()
        );

        $this->success(
            [
                'message' => __('Public AJAX request handled.', 'vondev-plugin-framework'),
            ]
        );
    }
}
