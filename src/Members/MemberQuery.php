<?php

declare(strict_types=1);

namespace Unity\Members;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Page;
use Unity\Core\RecordStatus;

/**
 * Which members to find, for {@see Interfaces\MemberFinder}.
 *
 * Every condition given has to hold. With none, it is every published member.
 */
final readonly class MemberQuery
{
    /**
     * @param array<int, int>|null $ids Only these records. An empty list
     *                                  matches nothing; null leaves it open.
     * @param string $search Words to look for; empty for no search
     * @param int|null $homeGroupId Only members of this home group
     * @param string|null $anonymousName Only members with exactly this name
     * @param bool $withoutCommittee Only members on no committee at all
     * @param bool $sortedByName By name, A to Z. Otherwise newest first.
     * @param Page|null $page Everything when null
     */
    public function __construct(
        public ?array $ids = null,
        public string $search = '',
        public ?int $homeGroupId = null,
        public ?string $anonymousName = null,
        public bool $withoutCommittee = false,
        public RecordStatus $status = RecordStatus::Published,
        public bool $sortedByName = false,
        public ?Page $page = null,
    ) {
    }
}
