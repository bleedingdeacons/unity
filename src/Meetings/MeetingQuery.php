<?php

declare(strict_types=1);

namespace Unity\Meetings;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Page;

/**
 * Which meetings to find, for {@see Interfaces\MeetingFinder}.
 *
 * Every condition given has to hold. With none, it is every published meeting,
 * by name.
 */
final readonly class MeetingQuery
{
    /**
     * @param array<int, int>|null $ids Only these records. An empty list
     *                                  matches nothing; null leaves it open.
     * @param string $search Words to look for; empty for no search
     * @param int|null $groupId Only meetings held by this group
     * @param int|null $day Only meetings on this day, Sunday being 0
     * @param bool|null $online Only those that answer isOnline() this way
     * @param Page|null $page Everything when null
     */
    public function __construct(
        public ?array $ids = null,
        public string $search = '',
        public ?int $groupId = null,
        public ?int $day = null,
        public ?bool $online = null,
        public ?Page $page = null,
    ) {
    }
}
