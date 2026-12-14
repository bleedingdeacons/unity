<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * The groups that attended each intergroup meeting. The subject is a group ID.
 *
 * findAll() and count() match `intergroup_meeting_id`, `meeting_label`,
 * `group_id`, `member_id`, `meeting_group` and `gsr_name`.
 *
 * @extends AttendanceRepository<IntergroupMeetingGroupAttendance>
 */
interface IntergroupMeetingGroupAttendanceRepository extends AttendanceRepository
{
    public function findById(int $id): ?IntergroupMeetingGroupAttendance;

    /**
     * Insert the record, or update it when it already has an ID.
     *
     * @return bool False when it failed, or the group is already recorded
     */
    public function save(IntergroupMeetingGroupAttendance $attendance): bool;
}
