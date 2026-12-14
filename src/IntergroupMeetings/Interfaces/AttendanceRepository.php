<?php

declare(strict_types=1);

namespace Unity\IntergroupMeetings\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Who attended an intergroup meeting.
 *
 * What the group and officer registers have in common. Each records that one
 * subject attended one meeting, at most once: a group in
 * {@see IntergroupMeetingGroupAttendanceRepository}, a service position in
 * {@see IntergroupMeetingOfficerAttendanceRepository}. Those two narrow the
 * record type, name what a subject is, and declare save(), whose parameter PHP
 * will not let a child interface narrow.
 *
 * @template-covariant TRecord of object
 */
interface AttendanceRepository
{
    /**
     * Find a record by its own ID.
     *
     * @return TRecord|null
     */
    public function findById(int $id): ?object;

    /**
     * Find all records matching the given arguments.
     *
     * `number`, `offset`, `orderby` and `order` page and sort them; any other
     * key is a column to match exactly. The child interfaces list theirs.
     *
     * @param array<string, mixed> $args
     * @return array<int, TRecord>
     */
    public function findAll(array $args = []): array;

    /**
     * Find all records for one intergroup meeting.
     *
     * @return array<int, TRecord>
     */
    public function findByIntergroupMeeting(int $intergroupMeetingId): array;

    /**
     * Count the records matching the given arguments, ignoring paging.
     *
     * @param array<string, mixed> $args
     */
    public function count(array $args = []): int;

    /** Whether the subject is recorded as attending the meeting. */
    public function existsFor(int $intergroupMeetingId, int $subjectId): bool;

    /**
     * Delete a record by its own ID.
     *
     * @return bool False only when the delete failed, not when nothing matched
     */
    public function delete(int $id): bool;

    /**
     * Delete the record of the subject attending the meeting.
     *
     * @return bool False only when the delete failed, not when nothing matched
     */
    public function deleteFor(int $intergroupMeetingId, int $subjectId): bool;

    /**
     * Empty the register.
     *
     * @return int How many records were deleted
     */
    public function deleteAll(): int;

    /**
     * The meetings the register holds records for, newest first.
     *
     * Labels are copied into each record when it is made, so a meeting since
     * renamed or deleted is still listed under the name people signed in to.
     * One label is listed once, with the latest meeting that used it.
     *
     * @return array<int, array{label: string, meetingId: int}>
     */
    public function meetingLabels(): array;
}
