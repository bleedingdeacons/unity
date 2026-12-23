<?php

declare(strict_types=1);

namespace Unity\Positions;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Page;
use Unity\Core\RecordStatus;

/**
 * Which service positions to find, for {@see Interfaces\PositionFinder}.
 *
 * Every condition given has to hold. With none, it is every published
 * position, newest first.
 */
final readonly class PositionQuery
{
    /**
     * @param array<int, int>|null $ids Only these records. An empty list
     *                                  matches nothing; null leaves it open.
     * @param string $search Words to look for; empty for no search
     * @param Page|null $page Everything when null
     */
    public function __construct(
        public ?array $ids = null,
        public string $search = '',
        public RecordStatus $status = RecordStatus::Published,
        public ?Page $page = null,
    ) {
    }
}
