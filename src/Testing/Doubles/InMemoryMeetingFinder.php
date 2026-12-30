<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Meetings\Interfaces\Meeting;
use Unity\Meetings\Interfaces\MeetingFinder;
use Unity\Meetings\MeetingQuery;

/**
 * Finds meetings held in memory, applying every condition for real.
 *
 * Kept in the order given. A Meeting does not say which group holds it, so a
 * test maps meeting IDs to group IDs; one left out belongs to no group.
 */
final class InMemoryMeetingFinder implements MeetingFinder
{
    use MatchesQueries;

    /**
     * Every query asked, in order.
     *
     * @var array<int, MeetingQuery>
     */
    public array $asked = [];

    /**
     * @param array<int, Meeting> $meetings
     * @param array<int, int> $groupByMeetingId Meeting ID => group ID
     */
    public function __construct(
        private array $meetings = [],
        private array $groupByMeetingId = [],
    ) {
    }

    public function find(MeetingQuery $query): array
    {
        $this->asked[] = $query;

        return self::pageOf($query->page, $this->matching($query));
    }

    public function count(MeetingQuery $query): int
    {
        return count($this->matching($query));
    }

    /** @return array<int, Meeting> */
    private function matching(MeetingQuery $query): array
    {
        return array_values(array_filter(
            $this->meetings,
            fn (Meeting $meeting): bool => self::hasId($query->ids, $meeting->getId())
                && self::mentions($query->search, $meeting->getName())
                && ($query->day === null || $meeting->getDay() === $query->day)
                && ($query->online === null || $meeting->isOnline() === $query->online)
                && ($query->groupId === null
                    || ($this->groupByMeetingId[$meeting->getId()] ?? null) === $query->groupId)
        ));
    }
}
