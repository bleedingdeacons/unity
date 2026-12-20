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

it('reads anything unusable as nothing ticked', function (mixed $value) {
    expect(Availability::fromAcfValue($value))->toBe([]);
})->with([
    'null'           => [null],
    'false'          => [false],
    'empty string'   => [''],
    'empty list'     => [[]],
    'unknown choice' => [['Nights']],
    'not strings'    => [[0, true]],
]);

it('labels each case with its backing value', function () {
    expect(Availability::Weekends->label())->toBe('Weekends');
});
