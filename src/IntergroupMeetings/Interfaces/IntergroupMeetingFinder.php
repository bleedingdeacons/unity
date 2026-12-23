<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\IntergroupMeetings\IntergroupMeetingQuery;

/**
 * Finds intergroup meetings by what they are, rather than by how they are stored.
 *
 * Newer than {@see IntergroupMeetingRepository}, so a storage plugin may not have it:
 * check with has() before asking the container for it.
 */
interface IntergroupMeetingFinder
{
    /**
     * The intergroup meetings matching the query.
     *
     * @return array<int, IntergroupMeeting>
     */
    public function find(IntergroupMeetingQuery $query): array;

    /** How many match on every page together. */
    public function count(IntergroupMeetingQuery $query): int;
}
