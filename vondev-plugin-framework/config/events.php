<?php
/**
 * Event listener configuration.
 *
 * @package VonDev\Plugin
 */

declare(strict_types=1);

use VonDev\Plugin\Events\FrameworkBooted;
use VonDev\Plugin\Listeners\LogFrameworkBooted;

return [
    'listeners' => [
        FrameworkBooted::class => [
            LogFrameworkBooted::class,
        ],
    ],
];
