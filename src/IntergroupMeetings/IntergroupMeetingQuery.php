<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use DateTimeInterface;
use Unity\Core\Page;
use Unity\Core\RecordStatus;

/**
 * Which intergroup meetings to find, for
 * {@see Interfaces\IntergroupMeetingFinder}.
 *
 * Every condition given has to hold. With none, it is every published
 * intergroup meeting, most recently created first.
 */
final readonly class IntergroupMeetingQuery
{
    /**
     * @param DateTimeInterface|null $from Only those held on this day or later
     * @param DateTimeInterface|null $to Only those held on this day or earlier
     * @param Page|null $page Everything when null
     */
    public function __construct(
        public ?DateTimeInterface $from = null,
        public ?DateTimeInterface $to = null,
        public RecordStatus $status = RecordStatus::Published,
        public ?Page $page = null,
    ) {
    }
}
