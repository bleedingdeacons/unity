<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\RecordStatus;
use Unity\Members\Interfaces\Member;
use Unity\Members\Interfaces\MemberFinder;
use Unity\Members\MemberQuery;

/**
 * Finds members held in memory, applying every condition for real.
 *
 * Kept in the order given, which stands for newest first. A Member does not
 * say whether it is on a committee, published or in the bin, so a test names
 * the IDs that are.
 */
final class InMemoryMemberFinder implements MemberFinder
{
    use MatchesQueries;

    /**
     * Every query asked, in order.
     *
     * @var array<int, MemberQuery>
     */
    public array $asked = [];

    /**
     * @param array<int, Member> $members
     * @param array<int, int> $onCommittees IDs of those on a committee
     * @param array<int, int> $drafts IDs of those not published
     * @param array<int, int> $trashed IDs of those in the bin
     */
    public function __construct(
        private array $members = [],
        private array $onCommittees = [],
        private array $drafts = [],
        private array $trashed = [],
    ) {
    }

    public function find(MemberQuery $query): array
    {
        $this->asked[] = $query;

        return self::pageOf($query->page, $this->matching($query));
    }

    public function count(MemberQuery $query): int
    {
        return count($this->matching($query));
    }

    /** @return array<int, Member> */
    private function matching(MemberQuery $query): array
    {
        $matching = array_values(array_filter(
            $this->members,
            fn (Member $member): bool => self::hasId($query->ids, $member->getId())
                && $this->hasStatus($query->status, $member->getId())
                && self::mentions($query->search, $member->getAnonymousName())
                && ($query->homeGroupId === null || $member->getHomeGroup() === $query->homeGroupId)
                && ($query->anonymousName === null || $member->getAnonymousName() === $query->anonymousName)
                && (!$query->withoutCommittee || !in_array($member->getId(), $this->onCommittees, true))
        ));

        if ($query->sortedByName) {
            usort($matching, static fn (Member $a, Member $b): int => strcasecmp(
                $a->getAnonymousName(),
                $b->getAnonymousName()
            ));
        }

        return $matching;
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
