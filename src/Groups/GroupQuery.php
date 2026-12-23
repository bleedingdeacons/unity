<?php

declare(strict_types=1);

namespace Unity\Groups;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Page;

/**
 * Which groups to find, for {@see Interfaces\GroupFinder}.
 *
 * Every condition given has to hold. With none, it is every published group,
 * newest first.
 */
final readonly class GroupQuery
{
    /**
     * @param array<int, int>|null $ids Only these records. An empty list
     *                                  matches nothing; null leaves it open.
     * @param string $search Words to look for; empty for no search
     * @param int|null $districtId Only groups in this district
     * @param Page|null $page Everything when null
     */
    public function __construct(
        public ?array $ids = null,
        public string $search = '',
        public ?int $districtId = null,
        public ?Page $page = null,
    ) {
    }
}
