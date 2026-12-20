<?php

declare(strict_types=1);

namespace Unity\Members\Interfaces;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

use Unity\Core\Interfaces\KeyValueStoreInterface;
use Unity\Members\Availability;
use Unity\Members\PreferredContact;
use Unity\Members\ResponderCertification;

/**
 * Member Interface
 *
 * Extends {@see KeyValueStoreInterface}: a member carries a store of named
 * values beside its fields, for what a plugin needs to remember about a
 * member that Unity's own fields don't cover (Reach's `AppleUserId`, for
 * one). The values are live, not part of this immutable snapshot.
 */
interface Member extends KeyValueStoreInterface
{
    public function getId(): int;
    public function getAnonymousName(): string;
    public function showAnonymousName(): bool;
    public function showMemberProfile(): bool;
    public function getAnonymousProfile(): string;
    public function getIntergroupPosition(): int;
    public function getIntergroupPositionRotation(): string;
    public function getHomeGroup(): int;
    public function isGSR(): bool;
    public function getMeetingPO(): mixed;
    public function getPersonalEmail(): string;
    public function getMobileNumber(): string;

    /**
     * The member's landline number
     *
     * Personal data on the same footing as {@see getMobileNumber()}, and
     * obscured by Scrutiny alongside it.
     *
     * @return string The landline number, empty string if none
     */
    public function getLandlineNumber(): string;

    /**
     * Which of the member's two numbers should be rung
     *
     * {@see PreferredContact::Mobile} whenever
     * {@see getLandlineNumber()} is empty — with one number there is
     * nothing to choose between.
     *
     * @return PreferredContact
     */
    public function getPreferredContact(): PreferredContact;

    /**
     * Whether the member is available for 12th-step calls
     *
     * @return bool
     */
    public function isTwelfthStepper(): bool;

    /**
     * Whether the member is available as a telephone responder
     *
     * Distinct from {@see isTwelfthStepper()}: a telephone responder
     * handles inbound helpline calls rather than (or in addition to)
     * direct 12th-step visits.
     *
     * @return bool
     */
    public function isTelephoneResponder(): bool;

    /**
     * How far the member has got through responder certification
     *
     * Only meaningful alongside {@see isTelephoneResponder()}: the backing
     * ACF field is hidden — and therefore stores nothing — for members who
     * are not responders, so they read as
     * {@see ResponderCertification::None}.
     *
     * @return ResponderCertification
     */
    public function getResponderCertification(): ResponderCertification;

    /**
     * Whether the member is a panellist for other telephone responders
     *
     * True only for a telephone responder who is currently certified and is
     * marked as a panellist; see {@see \Unity\Members\TelephonePanellist}. Losing
     * either of the first two ends it.
     *
     * @return bool
     */
    public function isTelephonePanellist(): bool;

    /**
     * The panellist assigned to this member as a telephone responder
     *
     * Not to be confused with {@see isTelephonePanellist()}, which is about this
     * member being a panellist for others. The backing ACF field is named
     * `telephone-panellist` and labelled "Assigned Panellist".
     *
     * @return int The panellist's member post ID, 0 if none assigned
     */
    public function getAssignedPanellist(): int;

    /**
     * Geographic area the member covers for 12th-step calls
     *
     * @return string
     */
    public function getArea(): string;

    /**
     * Forms of contact the member accepts for 12th-step calls.
     *
     * Backed by an ACF checkbox field; returned as a list of the
     * selected option values (empty array when nothing is selected).
     *
     * @return array<int, string>
     */
    public function getAccepts(): array;

    /**
     * GDPR: whether the member has accepted the privacy policy
     *
     * @return bool
     */
    public function isGdprAccepted(): bool;

    /**
     * GDPR: timestamp of acceptance, normalised to ISO 8601 (Y-m-d H:i:s)
     *
     * Empty string when the member has never accepted.
     *
     * @return string
     */
    public function getGdprAcceptedAt(): string;

    /**
     * GDPR: version of the privacy policy that was accepted
     *
     * @return string
     */
    public function getGdprAcceptanceVersion(): string;

    /**
     * GDPR: how acceptance was captured (e.g. "web-form", "import", "manual")
     *
     * @return string
     */
    public function getGdprAcceptanceMethod(): string;

    /**
     * GDPR: the exact statement the member accepted
     *
     * @return string
     */
    public function getGdprAcceptanceStatement(): string;

    /**
     * Whether somebody has checked that this member is who they say they are
     *
     * Needed to use Link and Monitor. False for somebody who was added by an
     * application form and whom nobody has checked yet. True unless the member
     * has been marked otherwise, so a member from before the field existed is
     * verified.
     *
     * @return bool
     */
    public function isVerified(): bool;

    /**
     * Whether the member has their own transport
     *
     * @return bool
     */
    public function hasTransport(): bool;

    /**
     * When the member is available for service
     *
     * Never empty: a member with nothing set is available at all times. All is
     * never beside another time; see {@see Availability::resolve()}.
     *
     * @return non-empty-list<Availability>
     */
    public function getAvailability(): array;

    /**
     * Get the last updated timestamp
     *
     * @return string Last updated datetime string
     */
    public function getUpdated(): string;
}
