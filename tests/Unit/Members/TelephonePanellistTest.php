<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Members;

use Unity\Members\ResponderCertification;
use Unity\Members\TelephonePanellist;

/*
 * Tests for {@see TelephonePanellist}: only a certified telephone responder who
 * is marked as a panellist is one.
 */

it('accepts a certified responder who is marked as a panellist', function () {
    expect(TelephonePanellist::resolve(true, true, ResponderCertification::Certified))->toBeTrue();
});

it('refuses a certified responder who is not marked', function () {
    expect(TelephonePanellist::resolve(false, true, ResponderCertification::Certified))->toBeFalse();
});

it('refuses a marked member whose stored certification outlived being a responder', function () {
    expect(TelephonePanellist::resolve(true, false, ResponderCertification::Certified))->toBeFalse();
});

it('refuses every stage short of certified', function (ResponderCertification $stage) {
    expect(TelephonePanellist::resolve(true, true, $stage))->toBeFalse();
})->with([
    'none'        => [ResponderCertification::None],
    'applied'     => [ResponderCertification::Applied],
    'in training' => [ResponderCertification::InTraining],
    'pending'     => [ResponderCertification::Pending],
]);
