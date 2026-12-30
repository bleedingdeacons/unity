<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Finds what the officer attendance register holds under a meeting's name, or
 * for one service position.
 *
 * Newer than {@see IntergroupMeetingOfficerAttendanceRepository}, so check with
 * has() before asking the container for it.
 */
interface OfficerAttendanceFinder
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
     * @see GroupAttendanceFinder::findByMeetingLabel() For what a label is
     * @return array<int, IntergroupMeetingOfficerAttendance>
     */
    public function findByMeetingLabel(string $label): array;

    /**
     * Every record for a service position, in the order they were made.
     *
     * @return array<int, IntergroupMeetingOfficerAttendance>
     */
    public function findByPosition(int $positionId): array;
}
