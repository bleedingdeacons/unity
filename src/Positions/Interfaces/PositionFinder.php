<?php

declare(strict_types=1);

namespace Unity\Positions\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Positions\PositionQuery;

/**
 * Finds service positions by what they are, rather than by how they are stored.
 *
 * Newer than {@see PositionRepository}, so a storage plugin may not have it:
 * check with has() before asking the container for it.
 */
interface PositionFinder
{
    /**
     * The service positions matching the query.
     *
     * @return array<int, Position>
     */
    public function find(PositionQuery $query): array;

    /** How many match on every page together. */
    public function count(PositionQuery $query): int;
}
