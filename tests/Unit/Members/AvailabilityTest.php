<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Members;

use Unity\Members\Availability;

/*
 * Tests for the {@see Availability} enum: how the ticked boxes of the ACF
 * field are read.
 */

it('reads the ticked times, in a fixed order', function () {
    expect(Availability::fromAcfValue(['Weekends', 'Day']))->toBe([Availability::Day, Availability::Weekends])
        ->and(Availability::fromAcfValue(['Evening']))->toBe([Availability::Evening])
        ->and(Availability::fromAcfValue('Evening'))->toBe([Availability::Evening]);
});

it('reads nothing usable as All', function (mixed $value) {
    expect(Availability::fromAcfValue($value))->toBe([Availability::All]);
})->with([
    'null'           => [null],
    'false'          => [false],
    'empty string'   => [''],
    'empty list'     => [[]],
    'unknown choice' => [['Nights']],
    'not strings'    => [[0, true]],
]);

it('uses another time rather than All when both are ticked', function () {
    expect(Availability::fromAcfValue(['All']))->toBe([Availability::All])
        ->and(Availability::fromAcfValue(['All', 'Evening']))->toBe([Availability::Evening]);
});

it('settles a list of times the same way', function () {
    expect(Availability::resolve([]))->toBe([Availability::All])
        ->and(Availability::resolve([Availability::All, Availability::Day]))->toBe([Availability::Day])
        ->and(Availability::resolve([Availability::Weekends, Availability::Day]))->toBe([Availability::Day, Availability::Weekends]);
});

it('labels each case with its backing value', function () {
    expect(Availability::Weekends->label())->toBe('Weekends');
});
