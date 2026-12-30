<?php

declare(strict_types=1);

namespace Unity\Members\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Members\MemberQuery;

/**
 * Finds members by what they are, rather than by how they are stored.
 *
 * Newer than {@see MemberRepository}, so a storage plugin may not have it:
 * check with has() before asking the container for it.
 */
interface MemberFinder
{
    /**
     * The members matching the query.
     *
     * @return array<int, Member>
     */
    public function find(MemberQuery $query): array;

    /** How many match on every page together. */
    public function count(MemberQuery $query): int;
}
