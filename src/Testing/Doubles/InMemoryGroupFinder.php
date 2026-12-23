<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Groups\GroupQuery;
use Unity\Groups\Interfaces\Group;
use Unity\Groups\Interfaces\GroupFinder;

/**
 * Finds groups held in memory, applying every condition for real.
 * Kept in the order given, which stands for newest first.
 */
final class InMemoryGroupFinder implements GroupFinder
{
    use MatchesQueries;

    /**
     * Every query asked, in order.
     *
     * @var array<int, GroupQuery>
     */
    public array $asked = [];

    /**
     * @param array<int, Group> $groups
     */
    public function __construct(
        private array $groups = [],
    ) {
    }

    public function find(GroupQuery $query): array
    {
        $this->asked[] = $query;

        return self::pageOf($query->page, $this->matching($query));
    }

    public function count(GroupQuery $query): int
    {
        return count($this->matching($query));
    }

    /** @return array<int, Group> */
    private function matching(GroupQuery $query): array
    {
        return array_values(array_filter(
            $this->groups,
            fn (Group $group): bool => self::hasId($query->ids, $group->getId())
                && self::mentions($query->search, $group->getTitle())
                && ($query->districtId === null || $group->getDistrictId() === $query->districtId)
        ));
    }
}
