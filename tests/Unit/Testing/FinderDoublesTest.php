<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Testing;

use DateTimeImmutable;
use Unity\Core\Page;
use Unity\Core\RecordStatus;
use Unity\Groups\GroupQuery;
use Unity\IntergroupMeetings\Interfaces\IntergroupMeeting;
use Unity\IntergroupMeetings\IntergroupMeetingQuery;
use Unity\Meetings\MeetingQuery;
use Unity\Members\Interfaces\MemberLookup;
use Unity\Members\MemberQuery;
use Unity\Positions\PositionQuery;
use Unity\Testing\Doubles\GroupStub;
use Unity\Testing\Doubles\InMemoryGroupFinder;
use Unity\Testing\Doubles\InMemoryIntergroupMeetingFinder;
use Unity\Testing\Doubles\InMemoryMeetingFinder;
use Unity\Testing\Doubles\InMemoryMemberFinder;
use Unity\Testing\Doubles\InMemoryMemberRepository;
use Unity\Testing\Doubles\InMemoryPositionFinder;
use Unity\Testing\Doubles\MeetingStub;
use Unity\Testing\Doubles\MemberStub;
use Unity\Testing\Doubles\PositionStub;

/*
 * The in-memory finders ship for other plugins' suites. One that ignored a
 * condition would let a consumer's test pass while the consumer asked for the
 * wrong thing, so every condition is checked here.
 */

/**
 * @param array<int, object> $records
 * @return array<int, int>
 */
function foundIds(array $records): array
{
    return array_map(static fn (object $record): int => $record->getId(), $records);
}

it('applies every member condition', function (MemberQuery $query, array $expected) {
    $finder = new InMemoryMemberFinder(
        [
            new MemberStub(id: 3, anonymousName: 'Zoe Z', homeGroup: 12),
            new MemberStub(id: 1, anonymousName: 'alex A', homeGroup: 12),
            new MemberStub(id: 2, anonymousName: 'Alexandra B', homeGroup: 5),
            new MemberStub(id: 8, anonymousName: 'Draft D'),
            new MemberStub(id: 9, anonymousName: 'Binned B'),
        ],
        onCommittees: [3],
        drafts: [8],
        trashed: [9],
    );

    expect(foundIds($finder->find($query)))->toBe($expected);
})->with([
    'everyone published' => [new MemberQuery(), [3, 1, 2]],
    'by id' => [new MemberQuery(ids: [2, 3, 99]), [3, 2]],
    'an empty list of ids is nobody' => [new MemberQuery(ids: []), []],
    'by search' => [new MemberQuery(search: 'ALEX'), [1, 2]],
    'by home group' => [new MemberQuery(homeGroupId: 12), [3, 1]],
    'by exact name' => [new MemberQuery(anonymousName: 'Alexandra B'), [2]],
    'by part of a name' => [new MemberQuery(anonymousName: 'Alexandra'), []],
    'on no committee' => [new MemberQuery(withoutCommittee: true), [1, 2]],
    'by name, A to Z' => [new MemberQuery(sortedByName: true), [1, 2, 3]],
    'drafts too' => [new MemberQuery(status: RecordStatus::Any), [3, 1, 2, 8]],
    'in the bin' => [new MemberQuery(status: RecordStatus::Trashed), [9]],
    'conditions together' => [new MemberQuery(search: 'alex', homeGroupId: 5), [2]],
    'a page of the sorted list' => [new MemberQuery(sortedByName: true, page: new Page(2, 2)), [3]],
]);

it('counts every page together and remembers what was asked', function () {
    $finder = new InMemoryMemberFinder([new MemberStub(id: 1), new MemberStub(id: 2), new MemberStub(id: 3)]);
    $query = new MemberQuery(page: new Page(1, 2));

    expect($finder->find($query))->toHaveCount(2)
        ->and($finder->count($query))->toBe(3)
        ->and($finder->asked)->toBe([$query]);
});

it('applies every group condition', function (GroupQuery $query, array $expected) {
    $finder = new InMemoryGroupFinder([
        new GroupStub(id: 1, title: 'Hope', districtId: 4),
        new GroupStub(id: 2, title: 'New Hope', districtId: 5),
        new GroupStub(id: 3, title: 'Serenity', districtId: 4),
    ]);

    expect(foundIds($finder->find($query)))->toBe($expected);
})->with([
    [new GroupQuery(), [1, 2, 3]],
    [new GroupQuery(ids: [3, 1]), [1, 3]],
    [new GroupQuery(ids: []), []],
    [new GroupQuery(search: 'hope'), [1, 2]],
    [new GroupQuery(districtId: 4), [1, 3]],
    [new GroupQuery(page: new Page(2, 2)), [3]],
]);

it('applies every position condition', function (PositionQuery $query, array $expected) {
    $finder = new InMemoryPositionFinder(
        [
            new PositionStub(id: 1, longName: 'Chair'),
            new PositionStub(id: 2, longName: 'Vice Chair'),
            new PositionStub(id: 3, longName: 'Treasurer'),
            new PositionStub(id: 4, longName: 'Archivist'),
        ],
        drafts: [3],
        trashed: [4],
    );

    expect(foundIds($finder->find($query)))->toBe($expected);
})->with([
    [new PositionQuery(), [1, 2]],
    [new PositionQuery(ids: [2]), [2]],
    [new PositionQuery(ids: []), []],
    [new PositionQuery(search: 'vice'), [2]],
    [new PositionQuery(status: RecordStatus::Any), [1, 2, 3]],
    [new PositionQuery(status: RecordStatus::Trashed), [4]],
    [new PositionQuery(page: new Page(2, 1)), [2]],
]);

it('applies every meeting condition', function (MeetingQuery $query, array $expected) {
    $finder = new InMemoryMeetingFinder(
        [
            new MeetingStub(id: 1, name: 'Big Book', day: 0, online: true),
            new MeetingStub(id: 2, name: 'Beginners', day: 0),
            new MeetingStub(id: 3, name: 'Big Book', day: 2),
        ],
        [1 => 7, 3 => 7],
    );

    expect(foundIds($finder->find($query)))->toBe($expected);
})->with([
    [new MeetingQuery(), [1, 2, 3]],
    [new MeetingQuery(ids: [3]), [3]],
    [new MeetingQuery(ids: []), []],
    [new MeetingQuery(search: 'book'), [1, 3]],
    // Sunday is 0, which must not read as "any day".
    [new MeetingQuery(day: 0), [1, 2]],
    [new MeetingQuery(online: true), [1]],
    [new MeetingQuery(online: false), [2, 3]],
    [new MeetingQuery(groupId: 7), [1, 3]],
    [new MeetingQuery(page: new Page(2, 2)), [3]],
]);

it('applies every intergroup meeting condition', function (IntergroupMeetingQuery $query, array $expected) {
    $meetings = [];

    foreach ([1 => '2026-01-01', 2 => '2026-06-30', 3 => '2026-12-31', 4 => '2026-07-01'] as $id => $date) {
        $meeting = $this->createStub(IntergroupMeeting::class);
        $meeting->method('getId')->willReturn($id);
        $meeting->method('getDate')->willReturn($date);
        $meetings[] = $meeting;
    }

    $finder = new InMemoryIntergroupMeetingFinder($meetings, drafts: [4]);

    expect(foundIds($finder->find($query)))->toBe($expected);
})->with([
    [new IntergroupMeetingQuery(), [1, 2, 3]],
    // Both ends count, whatever the time of day.
    [
        new IntergroupMeetingQuery(
            from: new DateTimeImmutable('2026-01-01 23:00'),
            to: new DateTimeImmutable('2026-06-30 00:00')
        ),
        [1, 2],
    ],
    [new IntergroupMeetingQuery(from: new DateTimeImmutable('2026-01-02')), [2, 3]],
    [new IntergroupMeetingQuery(status: RecordStatus::Any), [1, 2, 3, 4]],
    [new IntergroupMeetingQuery(page: new Page(2, 2)), [3]],
]);

it('takes any member repository where members are only looked up', function () {
    expect(new InMemoryMemberRepository())->toBeInstanceOf(MemberLookup::class);
});
