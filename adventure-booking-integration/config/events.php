<?php
/**
 * Event listener configuration.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

use VonDev\AdventureBookingIntegration\Events\FrameworkBooted;
use VonDev\AdventureBookingIntegration\Listeners\LogFrameworkBooted;

return [
    'listeners' => [
        FrameworkBooted::class => [
            LogFrameworkBooted::class,
        ],
    ],
];
