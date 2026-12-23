<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Finds what the group attendance register holds under a meeting's name.
 *
 * Newer than {@see IntergroupMeetingGroupAttendanceRepository}, so check with
 * has() before asking the container for it.
 */
interface GroupAttendanceFinder
{
    /**
     * The meetings the register holds records for, newest first.
     *
     * @see AttendanceRepository::meetingLabels() For how labels are listed
     * @return array<int, array{label: string, meetingId: int}>
     */
    public function meetingLabels(): array;

    /**
     * The records made under this meeting label, in the order they were made.
     *
     * Labels are copied into a record when it is made, so this also finds
     * those of a meeting since renamed or deleted.
     *
     * @return array<int, IntergroupMeetingGroupAttendance>
     */
    public function findByMeetingLabel(string $label): array;
}
