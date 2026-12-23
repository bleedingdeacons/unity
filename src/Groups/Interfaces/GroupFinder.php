<?php

declare(strict_types=1);

namespace Unity\Groups\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Groups\GroupQuery;

/**
 * Finds groups by what they are, rather than by how they are stored.
 *
 * Newer than {@see GroupRepository}, so a storage plugin may not have it:
 * check with has() before asking the container for it.
 */
interface GroupFinder
{
    /**
     * The groups matching the query.
     *
     * @return array<int, Group>
     */
    public function find(GroupQuery $query): array;

    /** How many match on every page together. */
    public function count(GroupQuery $query): int;
}
