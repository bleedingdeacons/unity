<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The officers who attended each intergroup meeting.
 *
 * The subject is the ID of the service position, not of the member holding it,
 * although the column and the record both call it the officer ID.
 *
 * findAll() and count() match `intergroup_meeting_id`, `meeting_label`,
 * `officer_id`, `position_name` and `officer_name`.
 *
 * @extends AttendanceRepository<IntergroupMeetingOfficerAttendance>
 */
interface IntergroupMeetingOfficerAttendanceRepository extends AttendanceRepository
{
    public function findById(int $id): ?IntergroupMeetingOfficerAttendance;

    /**
     * Insert the record, or update it when it already has an ID.
     *
     * @return bool False when it failed, or the officer is already recorded
     */
    public function save(IntergroupMeetingOfficerAttendance $attendance): bool;

    /**
     * Update the position name and officer name on the attendance record
     * for a given officer at a specific intergroup meeting.
     *
     * Used when a member's service position or name changes on the day
     * of an intergroup meeting so that the attendance record stays in sync.
     *
     * @param int    $intergroupMeetingId The intergroup meeting ID
     * @param int    $officerId           The officer ID the record is kept under
     * @param string $positionName        New position name (plain text)
     * @param string $officerName         New officer name (plain text)
     * @return int Number of rows updated
     */
    public function updateByMeetingAndOfficer(int $intergroupMeetingId, int $officerId, string $positionName, string $officerName): int;
}
