<?php

declare(strict_types=1);

namespace Unity\Meetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Meetings\MeetingQuery;

/**
 * Finds meetings by what they are, rather than by how they are stored.
 *
 * Newer than {@see MeetingRepository}, so a storage plugin may not have it:
 * check with has() before asking the container for it.
 */
interface MeetingFinder
{
    /**
     * The meetings matching the query.
     *
     * @return array<int, Meeting>
     */
    public function find(MeetingQuery $query): array;

    /** How many match on every page together. */
    public function count(MeetingQuery $query): int;
}
