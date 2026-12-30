<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\RecordStatus;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeeting;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeetingFinder;
use Unity\IntergroupMeetings\IntergroupMeetingQuery;

/**
 * Finds intergroup meetings held in memory, applying every condition for real.
 *
 * Kept in the order given, which stands for newest first. Dates are compared
 * as Y-m-d, which is how an IntergroupMeeting gives them.
 */
final class InMemoryIntergroupMeetingFinder implements IntergroupMeetingFinder
{
    use MatchesQueries;

    /**
     * Every query asked, in order.
     *
     * @var array<int, IntergroupMeetingQuery>
     */
    public array $asked = [];

    /**
     * @param array<int, IntergroupMeeting> $intergroupMeetings
     * @param array<int, int> $drafts IDs of those not published
     * @param array<int, int> $trashed IDs of those in the bin
     */
    public function __construct(
        private array $intergroupMeetings = [],
        private array $drafts = [],
        private array $trashed = [],
    ) {
    }

    public function find(IntergroupMeetingQuery $query): array
    {
        $this->asked[] = $query;

        return self::pageOf($query->page, $this->matching($query));
    }

    public function count(IntergroupMeetingQuery $query): int
    {
        return count($this->matching($query));
    }

    /** @return array<int, IntergroupMeeting> */
    private function matching(IntergroupMeetingQuery $query): array
    {
        return array_values(array_filter(
            $this->intergroupMeetings,
            fn (IntergroupMeeting $intergroupMeeting): bool => $this->hasStatus($query->status, $intergroupMeeting->getId())
                && ($query->from === null || $intergroupMeeting->getDate() >= $query->from->format('Y-m-d'))
                && ($query->to === null || $intergroupMeeting->getDate() <= $query->to->format('Y-m-d'))
        ));
    }

    private function hasStatus(RecordStatus $status, int $id): bool
    {
        $trashed = in_array($id, $this->trashed, true);

        return match ($status) {
            RecordStatus::Published => !$trashed && !in_array($id, $this->drafts, true),
            RecordStatus::Any => !$trashed,
            RecordStatus::Trashed => $trashed,
        };
    }
}
