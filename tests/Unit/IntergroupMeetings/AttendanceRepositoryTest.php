<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\IntergroupMeetings;

use ReflectionClass;
use ReflectionMethod;
use Unity\IntergroupMeetings\Interfaces\AttendanceRepository;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeetingGroupAttendance;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeetingGroupAttendanceRepository;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeetingOfficerAttendance;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeetingOfficerAttendanceRepository;

/*
 * The shape of the attendance contracts.
 *
 * The group and officer registers were two interfaces with the same methods
 * under different names, so nothing could be written once for both. These hold
 * them to one contract, and stop either growing a private name for something
 * they share.
 */

/** @return array<int, string> */
function attendanceMethods(string $interface): array
{
    $names = array_map(
        static fn (ReflectionMethod $method): string => $method->getName(),
        (new ReflectionClass($interface))->getMethods()
    );
    sort($names);

    return $names;
}

const ATTENDANCE_SHARED_METHODS = [
    'count',
    'delete',
    'deleteAll',
    'deleteFor',
    'existsFor',
    'findAll',
    'findById',
    'findByIntergroupMeeting',
    'meetingLabels',
];

test('the shared contract is what both registers can do', function () {
    expect(attendanceMethods(AttendanceRepository::class))->toBe(ATTENDANCE_SHARED_METHODS);
});

test('each register adds only what is its own', function (string $interface, array $own) {
    expect(is_subclass_of($interface, AttendanceRepository::class))->toBeTrue()
        ->and(array_values(array_diff(attendanceMethods($interface), ATTENDANCE_SHARED_METHODS)))->toBe($own);
})->with([
    'groups' => [IntergroupMeetingGroupAttendanceRepository::class, ['save']],
    'officers' => [IntergroupMeetingOfficerAttendanceRepository::class, ['save', 'updateByMeetingAndOfficer']],
]);

test('each register finds and saves its own kind of record', function (string $interface, string $record) {
    $save = (new ReflectionMethod($interface, 'save'))->getParameters()[0];

    expect((string) (new ReflectionMethod($interface, 'findById'))->getReturnType())->toBe('?' . $record)
        ->and((string) $save->getType())->toBe($record);
})->with([
    'groups' => [IntergroupMeetingGroupAttendanceRepository::class, IntergroupMeetingGroupAttendance::class],
    'officers' => [IntergroupMeetingOfficerAttendanceRepository::class, IntergroupMeetingOfficerAttendance::class],
]);
