<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Testing;

use Closure;
use InvalidArgumentException;
use Unity\Core\DependencyNotRegisteredException;
use Unity\Core\Interfaces\KeyValueStoreInterface;
use Unity\Core\Interfaces\ValueLookup;
use Unity\Members\Availability;
use Unity\Members\Interfaces\Member;
use Unity\Members\Interfaces\MemberRepository;
use Unity\Members\ResponderCertification;
use Unity\Testing\Doubles\CommitteeStub;
use Unity\Testing\Doubles\FakeContainer;
use Unity\Testing\Doubles\GroupStub;
use Unity\Testing\Doubles\InMemoryCache;
use Unity\Testing\Doubles\InMemoryCommitteeRepository;
use Unity\Testing\Doubles\InMemoryGroupRepository;
use Unity\Testing\Doubles\InMemoryMeetingRepository;
use Unity\Testing\Doubles\InMemoryMemberRepository;
use Unity\Testing\Doubles\InMemoryPositionRepository;
use Unity\Testing\Doubles\LocationStub;
use Unity\Testing\Doubles\MeetingStub;
use Unity\Testing\Doubles\MemberStub;
use Unity\Testing\Doubles\PositionStub;
use Unity\Testing\Doubles\PostTypesStub;

/*
 * The doubles Unity ships for the rest of the suite.
 *
 * PHP already enforces the contracts at class-load time — a method added to
 * Member fails this file before it fails any consumer, which is the reason
 * these live in Unity rather than in a separate test package. What is asserted
 * here is the behaviour consumers actually lean on and that a signature check
 * would not catch: that the container caches, that the repository filters
 * responders, that rejectWrites throws.
 */

// No covers(): src/Testing is excluded from coverage in phpunit.xml, so naming
// those classes as covered targets attributes nothing and PHPUnit 13 rejects
// them outright. The @covers these replace had the same problem; it was
// simply never validated. The PHPUnit class carried #[CoversNothing]; Pest has
// no coversNothing(), so these tests now attribute whatever non-excluded
// source they happen to run.

describe('MemberStub', function () {
    it('satisfies the contract and defaults every field', function () {
        $member = new MemberStub();

        expect($member)->toBeInstanceOf(Member::class)
            ->and($member->getId())->toBe(0)
            ->and($member->getAnonymousName())->toBe('')
            ->and($member->isTelephoneResponder())->toBeFalse()
            ->and($member->getAccepts())->toBe([])
            ->and($member->getResponderCertification())->toBe(ResponderCertification::None)
            ->and($member->isTelephonePanellist())->toBeFalse()
            ->and($member->getAssignedPanellist())->toBe(0)
            ->and($member->isVerified())->toBeTrue()
            ->and($member->hasTransport())->toBeFalse()
            ->and($member->getAvailability())->toBe([Availability::All]);
    });

    it('returns what it was named with', function () {
        $member = new MemberStub(
            id: 7,
            anonymousName: 'Alice B',
            personalEmail: 'alice@example.test',
            telephoneResponder: true,
            responderCertification: ResponderCertification::Certified,
            telephonePanellist: true,
            assignedPanellist: 12,
            accepts: ['phone', 'email'],
            verified: false,
            hasTransport: true,
            availability: [Availability::Evening],
        );

        expect($member->getId())->toBe(7)
            ->and($member->getAnonymousName())->toBe('Alice B')
            ->and($member->getPersonalEmail())->toBe('alice@example.test')
            ->and($member->isTelephoneResponder())->toBeTrue()
            ->and($member->getResponderCertification())->toBe(ResponderCertification::Certified)
            ->and($member->isTelephonePanellist())->toBeTrue()
            ->and($member->getAssignedPanellist())->toBe(12)
            ->and($member->getAccepts())->toBe(['phone', 'email'])
            ->and($member->isVerified())->toBeFalse()
            ->and($member->hasTransport())->toBeTrue()
            ->and($member->getAvailability())->toBe([Availability::Evening]);
    });

    it('is a panellist without being a responder', function () {
        $member = new MemberStub(telephonePanellist: true);

        expect($member->isTelephonePanellist())->toBeTrue()
            ->and($member->isTelephoneResponder())->toBeFalse();
    });

    it('keeps extended values, sorted by key, and keeps their case', function () {
        $member = new MemberStub(extendedValues: ['Zeta' => 'z']);

        $member->setUnityExtendedValue('AppleUserId', 'apple-sub');

        expect($member->getUnityExtendedValue('AppleUserId'))->toBe('apple-sub')
            ->and($member->getUnityExtendedValue('appleuserid'))->toBeNull()
            ->and($member->allUnityExtendedValues())->toBe(['AppleUserId' => 'apple-sub', 'Zeta' => 'z']);

        $member->deleteUnityExtendedValue('AppleUserId');
        $member->deleteUnityExtendedValue('NeverSet');

        expect($member->allUnityExtendedValues())->toBe(['Zeta' => 'z']);
    });

    it('refuses an extended value key outside the pattern', function (string $key) {
        (new MemberStub())->getUnityExtendedValue($key);
    })->with(['', 'has space', 'dash-ed', str_repeat('a', 65)])
        ->throws(InvalidArgumentException::class);
});

describe('InMemoryMemberRepository', function () {
    it('finds the one member carrying an extended value', function () {
        $repository = new InMemoryMemberRepository([
            new MemberStub(id: 7, extendedValues: ['AppleUserId' => 'sub-7']),
            new MemberStub(id: 8, extendedValues: ['AppleUserId' => 'shared']),
            new MemberStub(id: 9, extendedValues: ['AppleUserId' => 'shared']),
        ]);

        expect($repository->findByValue('AppleUserId', 'sub-7')?->getId())->toBe(7)
            ->and($repository->findByValue('AppleUserId', 'nobody'))->toBeNull()
            ->and($repository->findByValue('AppleUserId', 'shared'))->toBeNull()
            ->and($repository->findByValue('AppleUserId', ''))->toBeNull();
    });

    it('reads back what it was seeded with', function () {
        $repository = new InMemoryMemberRepository([
            new MemberStub(id: 7, anonymousName: 'Alice B', personalEmail: 'alice@example.test'),
            new MemberStub(id: 8, anonymousName: 'Bob C'),
        ]);

        expect($repository)->toBeInstanceOf(MemberRepository::class)
            ->and($repository->count())->toBe(2)
            ->and($repository->findById(7)?->getAnonymousName())->toBe('Alice B')
            ->and($repository->findByEmail('alice@example.test')?->getId())->toBe(7)
            ->and($repository->findById(404))->toBeNull()
            ->and($repository->findByEmail('nobody@example.test'))->toBeNull();
    });

    it('matches email without regard to case', function () {
        // The real repository queries MySQL with '=' against a _ci collation,
        // so case does not matter there and must not matter here.
        $repository = new InMemoryMemberRepository([
            new MemberStub(id: 7, personalEmail: 'alice@example.test'),
        ]);

        expect($repository->findByEmail('ALICE@EXAMPLE.TEST')?->getId())->toBe(7)
            ->and($repository->findByEmail('Alice@Example.Test')?->getId())->toBe(7);
    });

    it('filters telephone responders', function () {
        $repository = new InMemoryMemberRepository([
            new MemberStub(id: 7, telephoneResponder: true),
            new MemberStub(id: 8, telephoneResponder: false),
        ]);

        // findAll() sees both; only the flagged one is a responder.
        expect($repository->findAll())->toHaveCount(2);

        $responders = $repository->findTelephoneResponders();
        expect($responders)->toHaveCount(1)
            ->and($responders[0]->getId())->toBe(7);
    });

    // Consumers hydrate a set of ids in one call rather than one at a time —
    // Reach's committee messaging does — and a double that ignored the filter
    // would let that look right in tests while handing back everybody.
    it('narrows to post__in', function () {
        $repository = new InMemoryMemberRepository([
            new MemberStub(id: 7),
            new MemberStub(id: 8),
            new MemberStub(id: 9),
        ]);

        $found = $repository->findAll(['post__in' => [9, 7]]);

        // Ordered by the ids given, not by insertion.
        expect(array_map(
            static fn ($member): int => $member->getId(),
            $found
        ))->toBe([9, 7]);

        // An id nobody holds is simply absent, not an error.
        expect($repository->findAll(['post__in' => [7, 404]]))->toHaveCount(1);

        // Anything else in $args is still ignored: this is a double, not a
        // query engine.
        expect($repository->findAll(['orderby' => 'title']))->toHaveCount(3)
            ->and($repository->findAll())->toHaveCount(3);
    });

    it('records writes and applies them', function () {
        $repository = new InMemoryMemberRepository([new MemberStub(id: 7, anonymousName: 'Alice B')]);

        $id = $repository->create('Carol D');
        expect($id)->toBe(8)
            ->and($repository->created)->toBe(['Carol D'])
            ->and($repository->findById(8)?->getAnonymousName())->toBe('Carol D');

        $renamed = new MemberStub(id: 7, anonymousName: 'Alice Z');
        expect($repository->update($renamed))->toBeTrue()
            ->and($repository->updated)->toBe([$renamed])
            ->and($repository->findById(7)?->getAnonymousName())->toBe('Alice Z');

        expect($repository->delete(7))->toBeTrue()
            ->and($repository->deleted)->toBe([7])
            ->and($repository->findById(7))->toBeNull();
    });

    it('rejects writes when asked to', function () {
        $repository = new InMemoryMemberRepository([new MemberStub(id: 7)], rejectWrites: true);

        $repository->delete(7);
    })->throws(\LogicException::class);
});

describe('FakeContainer', function () {
    it('resolves registered factories once and caches', function () {
        $container = new FakeContainer();
        $calls = 0;

        $container->register('service', function () use (&$calls): object {
            $calls++;

            return new \stdClass();
        });

        expect($container->has('service'))->toBeTrue()
            ->and($container->registeredIds())->toBe(['service']);

        $first = $container->get('service');
        expect($container->get('service'))->toBe($first)
            ->and($calls)->toBe(1);
    });

    it('prefers presets and passes itself to factories', function () {
        $seeded = new MemberStub(id: 7);
        $container = new FakeContainer([Member::class => $seeded]);
        $container->prime('answer', 42);

        $container->register('derived', static fn ($c): int => $c->get(Member::class)->getId());

        expect($container->get(Member::class))->toBe($seeded)
            ->and($container->get('answer'))->toBe(42)
            ->and($container->get('derived'))->toBe(7);
    });

    it('runs the factory without caching on build', function () {
        $container = new FakeContainer();
        $container->register('service', static fn (): object => new \stdClass());

        expect($container->build('service'))->not->toBe($container->build('service'));
    });

    it('falls back to the resolver for unknown ids', function () {
        $container = new FakeContainer([], static fn (string $id): string => 'resolved:' . $id);

        expect($container->get('whatever'))->toBe('resolved:whatever');
    });

    it('throws the real exception for unknown ids without a resolver', function () {
        $container = new FakeContainer();

        $container->get('missing');
    })->throws(DependencyNotRegisteredException::class);
});

describe('InMemoryCache', function () {
    it('answers false for a miss and the value for a hit', function () {
        $cache = new InMemoryCache();

        // False rather than null, because that is what wp_cache_get() answers
        // and what consumers branch on.
        expect($cache->get('absent', 'unity_members'))->toBeFalse();

        $cache->set('member_1', ['id' => 1], 'unity_members', 43200);

        expect($cache->get('member_1', 'unity_members'))->toBe(['id' => 1])
            ->and($cache->expiries['unity_members/member_1'])->toBe(43200);
    });

    it('answers a multi-get for every key and counts the round trip', function () {
        $cache = new InMemoryCache();
        $cache->set('member_1', 'Alice', 'unity_members');

        $found = $cache->getMultiple(['member_1', 'member_2'], 'unity_members');

        expect($found)->toBe(['member_1' => 'Alice', 'member_2' => false])
            ->and($cache->multiGets)->toBe(1)
            ->and($cache->reads)->toBe(['unity_members/member_1', 'unity_members/member_2']);
    });

    it('keeps groups apart', function () {
        $cache = new InMemoryCache();
        $cache->set('same', 'members', 'unity_members');
        $cache->set('same', 'meetings', 'unity_meetings');

        expect($cache->get('same', 'unity_members'))->toBe('members')
            ->and($cache->get('same', 'unity_meetings'))->toBe('meetings');
    });

    it('leaves no trace on eviction, and deleting what is gone fails', function () {
        $cache = new InMemoryCache();
        $cache->set('member_1', 'Alice', 'unity_members');

        $cache->evict('member_1', 'unity_members');

        expect($cache->get('member_1', 'unity_members'))->toBeFalse()
            ->and($cache->writes)->toBe(['unity_members/member_1'])
            ->and($cache->delete('member_1', 'unity_members'))->toBeFalse();
    });

    it('empties every group on flush', function () {
        $cache = new InMemoryCache();
        $cache->set('a', 1, 'unity_members');
        $cache->set('b', 2, 'unity_meetings');

        $cache->flush();

        expect($cache->get('a', 'unity_members'))->toBeFalse()
            ->and($cache->get('b', 'unity_meetings'))->toBeFalse();
    });
});

describe('extended values on every model stub', function () {
    it('keeps values, sorted by key, case kept, seeded through extendedValues:', function (Closure $make) {
        /** @var KeyValueStoreInterface $model */
        $model = $make(['Zeta' => 'z']);

        $model->setUnityExtendedValue('ExternalId', 'ext');

        expect($model->getUnityExtendedValue('ExternalId'))->toBe('ext')
            ->and($model->getUnityExtendedValue('externalid'))->toBeNull()
            ->and($model->allUnityExtendedValues())->toBe(['ExternalId' => 'ext', 'Zeta' => 'z']);

        $model->deleteUnityExtendedValue('ExternalId');
        $model->deleteUnityExtendedValue('NeverSet');

        expect($model->allUnityExtendedValues())->toBe(['Zeta' => 'z']);
    })->with('model stubs');

    it('refuses a seeded key outside the pattern', function (Closure $make) {
        $make(['has space' => 'x']);
    })->with('model stubs')->throws(InvalidArgumentException::class);
});

describe('findByValue on every in-memory repository', function () {
    it('finds the one model carrying a value, and null for none, several or empty', function (Closure $make) {
        /** @var ValueLookup<KeyValueStoreInterface> $repository */
        $repository = $make([
            7 => ['ExternalId' => 'ext-7'],
            8 => ['ExternalId' => 'shared'],
            9 => ['ExternalId' => 'shared'],
        ]);

        expect($repository->findByValue('ExternalId', 'ext-7')?->allUnityExtendedValues())->toBe(['ExternalId' => 'ext-7'])
            ->and($repository->findByValue('ExternalId', 'nobody'))->toBeNull()
            ->and($repository->findByValue('ExternalId', 'shared'))->toBeNull()
            ->and($repository->findByValue('ExternalId', ''))->toBeNull();
    })->with('in-memory repositories');

    it('refuses a key outside the pattern', function (Closure $make) {
        $make([])->findByValue('dash-ed', 'x');
    })->with('in-memory repositories')->throws(InvalidArgumentException::class);
});

dataset('model stubs', [
    'member' => [fn (array $values) => new MemberStub(extendedValues: $values)],
    'group' => [fn (array $values) => new GroupStub(extendedValues: $values)],
    'meeting' => [fn (array $values) => new MeetingStub(extendedValues: $values)],
    'position' => [fn (array $values) => new PositionStub(extendedValues: $values)],
    'location' => [fn (array $values) => new LocationStub(extendedValues: $values)],
    'committee' => [fn (array $values) => new CommitteeStub(extendedValues: $values)],
]);

/**
 * Each closure takes id => extended values and builds a repository of models
 * carrying them.
 */
dataset('in-memory repositories', [
    'member' => [fn (array $byId) => new InMemoryMemberRepository(array_map(
        static fn (int $id, array $v) => new MemberStub(id: $id, extendedValues: $v),
        array_keys($byId),
        $byId,
    ))],
    'group' => [fn (array $byId) => new InMemoryGroupRepository(array_map(
        static fn (int $id, array $v) => new GroupStub(id: $id, extendedValues: $v),
        array_keys($byId),
        $byId,
    ))],
    'meeting' => [fn (array $byId) => new InMemoryMeetingRepository(array_map(
        static fn (int $id, array $v) => new MeetingStub(id: $id, extendedValues: $v),
        array_keys($byId),
        $byId,
    ))],
    'position' => [fn (array $byId) => new InMemoryPositionRepository(array_map(
        static fn (int $id, array $v) => new PositionStub(id: $id, extendedValues: $v),
        array_keys($byId),
        $byId,
    ))],
    'committee' => [fn (array $byId) => new InMemoryCommitteeRepository(array_map(
        static fn (int $id, array $v) => new CommitteeStub(id: $id, slug: 'c' . $id, extendedValues: $v),
        array_keys($byId),
        $byId,
    ))],
]);

it('names the post types a site uses, unless a test names its own', function () {
    $postTypes = new PostTypesStub(member: 'a-member');

    expect([
        $postTypes->member(),
        $postTypes->position(),
        $postTypes->meeting(),
        $postTypes->group(),
        $postTypes->intergroupMeeting(),
        $postTypes->privacyPolicy(),
    ])->toBe(['a-member', 'intergroup-position', 'tsml_meeting', 'tsml_group', 'intergroup-meeting', 'privacy-policy']);
});
