<?php

declare(strict_types=1);

namespace Unity\Testing\Doubles;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\RecordStatus;
use Unity\Positions\Interfaces\Position;
use Unity\Positions\Interfaces\PositionFinder;
use Unity\Positions\PositionQuery;

/**
 * Finds service positions held in memory, applying every condition for real.
 * Kept in the order given, which stands for newest first. A Position does not
 * say whether it is published or in the bin, so a test names the IDs that are.
 */
final class InMemoryPositionFinder implements PositionFinder
{
    use MatchesQueries;

    /**
     * Every query asked, in order.
     *
     * @var array<int, PositionQuery>
     */
    public array $asked = [];

    /**
     * @param array<int, Position> $positions
     * @param array<int, int> $drafts IDs of those not published
     * @param array<int, int> $trashed IDs of those in the bin
     */
    public function __construct(
        private array $positions = [],
        private array $drafts = [],
        private array $trashed = [],
    ) {
    }

    public function find(PositionQuery $query): array
    {
        $this->asked[] = $query;

        return self::pageOf($query->page, $this->matching($query));
    }

    public function count(PositionQuery $query): int
    {
        return count($this->matching($query));
    }

    /** @return array<int, Position> */
    private function matching(PositionQuery $query): array
    {
        return array_values(array_filter(
            $this->positions,
            fn (Position $position): bool => self::hasId($query->ids, $position->getId())
                && $this->hasStatus($query->status, $position->getId())
                && self::mentions($query->search, $position->getLongName())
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
