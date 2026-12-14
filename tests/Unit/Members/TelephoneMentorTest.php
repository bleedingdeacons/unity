<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Members;

use Unity\Members\ResponderCertification;
use Unity\Members\TelephoneMentor;

/*
 * Tests for {@see TelephoneMentor}: only a certified telephone responder who
 * is marked as a mentor is one.
 */

it('accepts a certified responder who is marked as a mentor', function () {
    expect(TelephoneMentor::resolve(true, true, ResponderCertification::Certified))->toBeTrue();
});

it('refuses a certified responder who is not marked', function () {
    expect(TelephoneMentor::resolve(false, true, ResponderCertification::Certified))->toBeFalse();
});

it('refuses a marked member whose stored certification outlived being a responder', function () {
    expect(TelephoneMentor::resolve(true, false, ResponderCertification::Certified))->toBeFalse();
});

it('refuses every stage short of certified', function (ResponderCertification $stage) {
    expect(TelephoneMentor::resolve(true, true, $stage))->toBeFalse();
})->with([
    'none'        => [ResponderCertification::None],
    'applied'     => [ResponderCertification::Applied],
    'in training' => [ResponderCertification::InTraining],
    'pending'     => [ResponderCertification::Pending],
]);
