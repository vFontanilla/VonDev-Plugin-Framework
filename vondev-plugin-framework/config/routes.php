<?php
/**
 * Route configuration placeholders.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

use VonDev\Plugin\Ajax\ExampleAjax;
use VonDev\Plugin\Ajax\GoogleSheetsConnectionAjax;
use VonDev\Plugin\Rest\HealthController;

return [
    'rest' => [
        'namespace' => 'vondev/v1',
        'controllers' => [
            HealthController::class,
        ],
    ],
    'ajax' => [
        'prefix' => 'vondev',
        'actions' => [
            [
                'action' => 'vondev_example',
                'controller' => ExampleAjax::class,
                'method' => 'handle',
                'public' => false,
            ],
            [
                'action' => 'vondev_example',
                'controller' => ExampleAjax::class,
                'method' => 'handle_public',
                'authenticated' => false,
                'public' => true,
            ],
            [
                'action' => 'vondev_google_sheets_test',
                'controller' => GoogleSheetsConnectionAjax::class,
                'method' => 'handle',
                'public' => false,
            ],
        ],
    ],
];
