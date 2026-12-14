<?php

declare(strict_types=1);

namespace Unity\Members;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Who counts as a telephone mentor.
 *
 * A mentor trains other telephone responders and, in Reach, decides who is
 * certified. So only a responder who holds a current certification can be
 * one, whatever the `is-telephone-mentor` ACF field says.
 *
 * The field's conditional logic hides it from everyone else, but that is not
 * enough on its own. ACF keeps the value of a field it hides, so a mentor
 * whose certification is withdrawn still has "yes" stored, and so does anyone
 * marked before the rule existed. Every read and write goes through
 * {@see self::resolve()} instead, as {@see PreferredContact::resolve()} does
 * for the landline.
 */
final class TelephoneMentor
{
    /**
     * Whether a member with these values is a mentor.
     *
     * The responder flag is checked as well as the certification because the
     * certification is itself a conditional field: a member who stopped being
     * a responder can still have "Certified" stored.
     *
     * @param bool                   $marked             Whether the member is marked as a mentor
     * @param bool                   $telephoneResponder Whether the member is a telephone responder
     * @param ResponderCertification $certification      The member's certification stage
     */
    public static function resolve(
        bool $marked,
        bool $telephoneResponder,
        ResponderCertification $certification
    ): bool {
        return $marked && $telephoneResponder && $certification->isCertified();
    }
}
