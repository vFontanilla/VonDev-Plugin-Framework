<?php
/**
 * Base repository for database access.
 *
 * @package VonDev\AdventureBookingIntegration\Repositories
 */

declare(strict_types=1);

namespace VonDev\AdventureBookingIntegration\Repositories;

use wpdb;

abstract class Repository
{
    public function __construct(protected readonly wpdb $db)
    {
    }

    protected function table(string $name): string
    {
        return $this->db->prefix . $name;
    }
}
