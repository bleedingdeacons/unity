<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Members;

use Unity\Members\ResponderCertification;
use Unity\Members\TelephonePanellist;

/*
 * Tests for {@see TelephonePanellist}, which older releases of TSML for Unity
 * still call: whoever is marked is a panellist, certified responder or not.
 */

it('goes by the mark alone', function (bool $marked, bool $responder, ResponderCertification $stage) {
    expect(TelephonePanellist::resolve($marked, $responder, $stage))->toBe($marked);
})->with([
    'marked'     => [true],
    'not marked' => [false],
])->with([
    'a certified responder'    => [true, ResponderCertification::Certified],
    'an uncertified responder' => [true, ResponderCertification::Pending],
    'not a responder'          => [false, ResponderCertification::None],
]);
